/**
 * NOOR Native Capacitor Bridge (Android APK & iOS)
 * Enhances NoorApp when running inside Capacitor WebView with native LocalNotifications,
 * Geolocation, Share, Media Gallery export, StatusBar, and Hardware Back navigation.
 */
(function () {
  const cap = window.Capacitor;
  if (!cap || !cap.isNativePlatform || !cap.isNativePlatform()) {
    return;
  }

  const Plugins = cap.Plugins || {};
  const PRAYER_CHANNEL_ID = 'noor_prayer_alerts';
  let channelReady = false;
  let scheduleChain = Promise.resolve();
  let lastScheduleSig = '';

  function getApiBase() {
    return localStorage.getItem('noor_api_base') || 'https://noor-h.gt.tc';
  }

  // Rewrite relative ./api/index.php requests when running inside local mobile bundle
  const origFetch = window.fetch.bind(window);
  window.fetch = function (input, init) {
    if (typeof input === 'string' && input.startsWith('./api/index.php')) {
      const base = getApiBase().replace(/\/+$/, '');
      input = base + input.slice(1);
    }
    return origFetch(input, init);
  };

  async function initNativeShell() {
    try {
      if (Plugins.StatusBar) {
        await Plugins.StatusBar.setOverlaysWebView({ overlay: false });
        await Plugins.StatusBar.setBackgroundColor({ color: '#123D32' });
        await Plugins.StatusBar.setStyle({ style: 'DARK' });
      }
    } catch (_) {}

    try {
      if (Plugins.SplashScreen) {
        await Plugins.SplashScreen.hide();
      }
    } catch (_) {}

    try {
      if (Plugins.App) {
        Plugins.App.addListener('backButton', ({ canGoBack }) => {
          if (canGoBack && window.history.length > 1) {
            window.history.back();
          } else {
            Plugins.App.exitApp();
          }
        });
      }
    } catch (_) {}
  }

  async function ensurePrayerChannel() {
    if (channelReady || !Plugins.LocalNotifications || !Plugins.LocalNotifications.createChannel) {
      return;
    }
    try {
      const lang = document.documentElement.lang || 'ar';
      await Plugins.LocalNotifications.createChannel({
        id: PRAYER_CHANNEL_ID,
        name: lang === 'ar' ? 'تنبيهات مواقيت الصلاة' : 'Prayer Time Alerts',
        description: lang === 'ar' ? 'إشعارات الصلوات الخمس والأذان' : 'Daily 5 prayers notifications',
        importance: 5,
        visibility: 1,
        vibration: true,
        lights: true,
        lightColor: '#C7A45B'
      });
      channelReady = true;
    } catch (_) {}
  }

  async function ensureNotificationPermissions(promptUser = false) {
    if (!Plugins.LocalNotifications) {
      return { display: 'unavailable', exactAlarm: 'unavailable' };
    }
    let display = 'prompt';
    try {
      const perm = await Plugins.LocalNotifications.checkPermissions();
      display = perm && perm.display ? perm.display : 'prompt';
      if (display !== 'granted' && (promptUser || display === 'prompt')) {
        const req = await Plugins.LocalNotifications.requestPermissions();
        display = req && req.display ? req.display : display;
      }
    } catch (_) {}

    let exactAlarm = 'granted';
    try {
      if (Plugins.LocalNotifications.checkExactNotificationSetting) {
        const ex = await Plugins.LocalNotifications.checkExactNotificationSetting();
        exactAlarm = ex && ex.exact_alarm ? ex.exact_alarm : 'granted';
        if (exactAlarm !== 'granted' && promptUser && Plugins.LocalNotifications.changeExactNotificationSetting) {
          const exReq = await Plugins.LocalNotifications.changeExactNotificationSetting();
          exactAlarm = exReq && exReq.exact_alarm ? exReq.exact_alarm : exactAlarm;
        }
      }
    } catch (_) {}

    return { display, exactAlarm };
  }

  function scheduleNativePrayerNotifications(prayers, opts = {}) {
    if (!Plugins.LocalNotifications) return Promise.resolve({ scheduledCount: 0 });

    const run = async () => {
      try {
        const { display, exactAlarm } = await ensureNotificationPermissions(Boolean(opts.promptUser));
        if (display !== 'granted') {
          return { display, exactAlarm, scheduledCount: 0 };
        }

        await ensurePrayerChannel();

        const loc = JSON.parse(localStorage.getItem('noor_location') || '{"lat":21.4225,"lng":39.8262,"method":4}');
        const offsets = JSON.parse(localStorage.getItem('noor_offsets') || '{"fajr":0,"dhuhr":0,"asr":0,"maghrib":0,"isha":0}');
        const lang = document.documentElement.lang || 'ar';
        const sig = `${loc.lat},${loc.lng},${loc.method}|${JSON.stringify(offsets)}|${lang}|${new Date().toDateString()}`;
        if (!opts.force && sig === lastScheduleSig) {
          const info = JSON.parse(localStorage.getItem('noor_native_sched_info') || '{}');
          if (info && info.scheduledCount > 0) {
            return { display, exactAlarm, scheduledCount: info.scheduledCount };
          }
        }

        const pending = await Plugins.LocalNotifications.getPending();
        if (pending && Array.isArray(pending.notifications)) {
          const toCancel = pending.notifications
            .filter((n) => Number(n.id) >= 1000 && Number(n.id) < 3000)
            .map((n) => ({ id: n.id }));
          if (toCancel.length) {
            await Plugins.LocalNotifications.cancel({ notifications: toCancel });
          }
        }

        const names = {
          Fajr: lang === 'ar' ? 'الفجر' : 'Fajr',
          Dhuhr: lang === 'ar' ? 'الظهر' : 'Dhuhr',
          Asr: lang === 'ar' ? 'العصر' : 'Asr',
          Maghrib: lang === 'ar' ? 'المغرب' : 'Maghrib',
          Isha: lang === 'ar' ? 'العشاء' : 'Isha'
        };

        const now = new Date();
        const notifications = [];
        const prayerKeys = ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];

        // Schedule 7 days ahead with daily calculated prayer times
        for (let dayOffset = 0; dayOffset < 7; dayOffset++) {
          const targetDay = new Date(now.getFullYear(), now.getMonth(), now.getDate() + dayOffset, 12, 0, 0);
          const dayPrayers = window.NoorPrayer
            ? window.NoorPrayer.calculate(loc.lat || 21.4225, loc.lng || 39.8262, loc.method || 4, targetDay, offsets)
            : prayers;
          if (!dayPrayers) continue;

          prayerKeys.forEach((pKey, pIdx) => {
            const timeStr = dayPrayers[pKey] || '';
            const parts = timeStr.split(':').map(Number);
            if (parts.length < 2 || isNaN(parts[0]) || isNaN(parts[1])) return;

            const at = new Date(
              targetDay.getFullYear(),
              targetDay.getMonth(),
              targetDay.getDate(),
              parts[0],
              parts[1],
              0,
              0
            );
            if (at.getTime() <= Date.now() + 5000) return;

            notifications.push({
              id: 2000 + (dayOffset * 10) + pIdx,
              title: lang === 'ar'
                ? `حان الآن موعد صلاة ${names[pKey]} (${timeStr})`
                : `Prayer Time: ${names[pKey]} (${timeStr})`,
              body: lang === 'ar'
                ? 'حيّ على الصلاة • حيّ على الفلاح — منصة نور الإسلامية'
                : 'It is time for prayer — NOOR Islamic Platform',
              channelId: PRAYER_CHANNEL_ID,
              smallIcon: 'ic_stat_noor',
              iconColor: '#C7A45B',
              schedule: { at, allowWhileIdle: true },
              extra: { prayer: pKey, time: timeStr }
            });
          });
        }

        if (notifications.length) {
          await Plugins.LocalNotifications.schedule({ notifications });
        }

        lastScheduleSig = sig;
        localStorage.setItem('noor_native_sched_info', JSON.stringify({
          display,
          exactAlarm,
          scheduledCount: notifications.length,
          updatedAt: Date.now()
        }));

        return { display, exactAlarm, scheduledCount: notifications.length };
      } catch (_) {
        return { scheduledCount: 0 };
      }
    };

    scheduleChain = scheduleChain.then(run, run);
    return scheduleChain;
  }

  async function enablePrayerNotifications(prayers) {
    const res = await scheduleNativePrayerNotifications(prayers || null, { force: true, promptUser: true });
    return res;
  }

  async function testPrayerNotification() {
    if (!Plugins.LocalNotifications) return { ok: false, reason: 'unavailable' };
    const { display, exactAlarm } = await ensureNotificationPermissions(true);
    if (display !== 'granted') {
      return { ok: false, display, exactAlarm, reason: 'permission_denied' };
    }
    await ensurePrayerChannel();
    const lang = document.documentElement.lang || 'ar';
    const fireAt = new Date(Date.now() + 2000);
    await Plugins.LocalNotifications.schedule({
      notifications: [{
        id: 9901,
        title: lang === 'ar' ? 'NOOR | اختبار تنبيه الصلاة ✓' : 'NOOR | Prayer Alert Test ✓',
        body: lang === 'ar'
          ? 'تصل إشعارات الصلاة بنجاح على جهازك'
          : 'Prayer notifications are working properly on your device',
        channelId: PRAYER_CHANNEL_ID,
        smallIcon: 'ic_stat_noor',
        iconColor: '#C7A45B',
        schedule: { at: fireAt, allowWhileIdle: true }
      }]
    });
    return { ok: true, display, exactAlarm };
  }

  async function getNotificationDiagnostics() {
    if (!Plugins.LocalNotifications) {
      return { display: 'unavailable', exactAlarm: 'unavailable', pendingCount: 0 };
    }
    let display = 'prompt';
    let exactAlarm = 'granted';
    let pendingCount = 0;
    try {
      const p = await Plugins.LocalNotifications.checkPermissions();
      display = p?.display || 'prompt';
    } catch (_) {}
    try {
      if (Plugins.LocalNotifications.checkExactNotificationSetting) {
        const ex = await Plugins.LocalNotifications.checkExactNotificationSetting();
        exactAlarm = ex?.exact_alarm || 'granted';
      }
    } catch (_) {}
    try {
      const pend = await Plugins.LocalNotifications.getPending();
      pendingCount = Array.isArray(pend?.notifications) ? pend.notifications.length : 0;
    } catch (_) {}
    return { display, exactAlarm, pendingCount };
  }

  async function saveCardImage(dataUrl, filename = 'noor-dawah-card.png') {
    if (Plugins.NoorMedia && Plugins.NoorMedia.saveImageToGallery) {
      return Plugins.NoorMedia.saveImageToGallery({ dataUrl, filename });
    }
    // Fallback for iOS or platforms without NoorMedia
    return shareCardImage(dataUrl, filename, 'NOOR | بطاقة دعوية', '');
  }

  async function shareCardImage(dataUrl, filename = 'noor-dawah-card.png', title = 'NOOR | بطاقة دعوية', text = '') {
    if (Plugins.NoorMedia && Plugins.NoorMedia.shareImage) {
      return Plugins.NoorMedia.shareImage({ dataUrl, filename, title, text });
    }
    if (navigator.share && navigator.canShare) {
      try {
        const res = await origFetch(dataUrl);
        const blob = await res.blob();
        const file = new File([blob], filename, { type: 'image/png' });
        if (navigator.canShare({ files: [file] })) {
          await navigator.share({ title, text, files: [file] });
          return { ok: true };
        }
      } catch (_) {}
    }
    if (Plugins.Share) {
      await Plugins.Share.share({ title, text: text || title, dialogTitle: title });
      return { ok: true };
    }
    throw new Error('share_unavailable');
  }

  window.NoorNative = {
    isNative: true,
    platform: cap.getPlatform ? cap.getPlatform() : 'native',
    scheduleNativePrayerNotifications,
    enablePrayerNotifications,
    testPrayerNotification,
    getNotificationDiagnostics,
    saveCardImage,
    shareCardImage,
    async getAppInfo() {
      try {
        if (Plugins.App && Plugins.App.getInfo) {
          return await Plugins.App.getInfo();
        }
      } catch (_) {}
      return { version: '1.0.2', build: '3' };
    },
    openExternalUrl(url) {
      if (!url) return;
      try {
        window.open(url, '_system');
      } catch (_) {
        window.location.href = url;
      }
    },
    async shareNative(title, text) {
      if (Plugins.Share) {
        await Plugins.Share.share({ title, text, dialogTitle: title });
        return true;
      }
      return false;
    },
    async getCurrentPosition() {
      if (Plugins.Geolocation) {
        return Plugins.Geolocation.getCurrentPosition({ enableHighAccuracy: true, timeout: 10000 });
      }
      return null;
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    initNativeShell();
    document.querySelectorAll('.web-only-download-banner').forEach((el) => el.classList.add('hidden'));
    setTimeout(() => {
      try {
        const loc = JSON.parse(localStorage.getItem('noor_location') || '{"lat":21.4225,"lng":39.8262,"method":4}');
        const offsets = JSON.parse(localStorage.getItem('noor_offsets') || '{}');
        if (window.NoorPrayer) {
          const prayers = window.NoorPrayer.calculate(loc.lat, loc.lng, loc.method || 4, new Date(), offsets);
          scheduleNativePrayerNotifications(prayers, { promptUser: !localStorage.getItem('noor_notif_prompted') });
          localStorage.setItem('noor_notif_prompted', '1');
        }
      } catch (_) {}
    }, 1200);
  });
})();
