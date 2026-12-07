/**
 * NOOR Native Capacitor Bridge (Android APK & iOS)
 * Enhances NoorApp when running inside Capacitor WebView with native LocalNotifications,
 * Geolocation, Share, StatusBar, and Hardware Back navigation.
 */
(function () {
  const cap = window.Capacitor;
  if (!cap || !cap.isNativePlatform || !cap.isNativePlatform()) {
    return;
  }

  const Plugins = cap.Plugins || {};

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

  async function scheduleNativePrayerNotifications(prayers) {
    if (!Plugins.LocalNotifications || !prayers) return;
    try {
      const perm = await Plugins.LocalNotifications.checkPermissions();
      if (perm.display !== 'granted') {
        const req = await Plugins.LocalNotifications.requestPermissions();
        if (req.display !== 'granted') return;
      }

      const pending = await Plugins.LocalNotifications.getPending();
      if (pending && Array.isArray(pending.notifications) && pending.notifications.length) {
        await Plugins.LocalNotifications.cancel({
          notifications: pending.notifications.map((n) => ({ id: n.id }))
        });
      }

      const lang = document.documentElement.lang || 'ar';
      const names = {
        Fajr: lang === 'ar' ? 'الفجر' : 'Fajr',
        Dhuhr: lang === 'ar' ? 'الظهر' : 'Dhuhr',
        Asr: lang === 'ar' ? 'العصر' : 'Asr',
        Maghrib: lang === 'ar' ? 'المغرب' : 'Maghrib',
        Isha: lang === 'ar' ? 'العشاء' : 'Isha'
      };

      const now = new Date();
      const notifications = [];
      let id = 1001;

      ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'].forEach((pKey) => {
        const parts = (prayers[pKey] || '').split(':').map(Number);
        if (parts.length < 2 || isNaN(parts[0]) || isNaN(parts[1])) return;
        const at = new Date(now);
        at.setHours(parts[0], parts[1], 0, 0);
        if (at <= now) at.setDate(at.getDate() + 1);

        notifications.push({
          id: id++,
          title: lang === 'ar' ? `حان الآن موعد صلاة ${names[pKey]}` : `Prayer Time: ${names[pKey]}`,
          body: lang === 'ar'
            ? 'حيّ على الصلاة — منصة نور الإسلامية'
            : 'It is time for prayer — NOOR Islamic Platform',
          schedule: { at, allowWhileIdle: true },
          extra: { prayer: pKey }
        });
      });

      if (notifications.length) {
        await Plugins.LocalNotifications.schedule({ notifications });
      }
    } catch (_) {}
  }

  window.NoorNative = {
    isNative: true,
    platform: cap.getPlatform ? cap.getPlatform() : 'native',
    scheduleNativePrayerNotifications,
    async getAppInfo() {
      try {
        if (Plugins.App && Plugins.App.getInfo) {
          return await Plugins.App.getInfo();
        }
      } catch (_) {}
      return { version: '1.0.0', build: '1' };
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
    // Hook into NoorPrayer calculation results if present
    setTimeout(() => {
      try {
        const loc = JSON.parse(localStorage.getItem('noor_location') || '{"lat":21.4225,"lng":39.8262,"method":4}');
        const offsets = JSON.parse(localStorage.getItem('noor_offsets') || '{}');
        if (window.NoorPrayer) {
          const prayers = window.NoorPrayer.calculate(loc.lat, loc.lng, loc.method || 4, new Date(), offsets);
          scheduleNativePrayerNotifications(prayers);
        }
      } catch (_) {}
    }, 1500);
  });
})();
