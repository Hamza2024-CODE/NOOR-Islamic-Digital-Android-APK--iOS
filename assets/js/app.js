/**
 * NOOR (منصة نور الإسلامية) — Unified Frontend Controller
 */
window.NoorApp = (function () {
  const state = {
    lang: document.documentElement.lang || 'ar',
    theme: localStorage.getItem('noor_theme') || 'light',
    location: JSON.parse(localStorage.getItem('noor_location') || '{"city":"Makkah","lat":21.4225,"lng":39.8262,"method":4}'),
    offsets: JSON.parse(localStorage.getItem('noor_offsets') || '{"fajr":0,"dhuhr":0,"asr":0,"maghrib":0,"isha":0}'),
    prayers: null,
    audio: new Audio(),
    isPlaying: false,
    repeatTrack: false,
    currentTrack: null,
    surahs: [],
    currentSurahId: Number(localStorage.getItem('noor_last_surah') || 1),
    currentReciter: localStorage.getItem('noor_reciter') || 'mishaari_raashid_al_3afaasee',
    mushafMode: localStorage.getItem('noor_mushaf_mode') === '1',
    lastSurahData: null,
  };

  let audioUnlocked = false;
  let isUnlockingAudio = false;
  let lastAdhanAudioUrl = localStorage.getItem('noor_adhan_url') || 'https://www.islamcan.com/audio/adhan/azan1.mp3';

  function unlockAudio() {
    if (audioUnlocked) return;
    try {
      const Ctx = window.AudioContext || window.webkitAudioContext;
      if (Ctx) {
        const ctx = new Ctx();
        if (ctx.state === 'suspended') ctx.resume();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        gain.gain.value = 0.0001;
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start();
        osc.stop(ctx.currentTime + 0.02);
      }
      if (!state.audio.src && !state.currentTrack && !state.isPlaying) {
        isUnlockingAudio = true;
        state.audio.muted = true;
        state.audio.src = 'data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA';
        state.audio.play().then(() => {
          state.audio.pause();
          state.audio.currentTime = 0;
          state.audio.removeAttribute('src');
          state.audio.load();
          state.audio.muted = false;
          isUnlockingAudio = false;
        }).catch(() => {
          state.audio.removeAttribute('src');
          state.audio.muted = false;
          isUnlockingAudio = false;
        });
      }
      audioUnlocked = true;
      localStorage.setItem('noor_audio_armed', '1');
      updateAdhanArmBadge();
    } catch (_) {
      isUnlockingAudio = false;
    }
  }

  function updateAdhanArmBadge() {
    const btn = document.getElementById('home-adhan-arm-btn');
    if (!btn) return;
    if (audioUnlocked) {
      btn.classList.remove('bg-amber-400', 'text-emerald-950');
      btn.classList.add('bg-emerald-500/25', 'text-emerald-100', 'border-emerald-300/40');
      btn.innerHTML = '<i data-lucide="volume-2" class="w-3.5 h-3.5"></i><span>' + (state.lang === 'ar' ? 'الأذان التلقائي مُفعّل ✓' : 'Auto-Adhan Armed ✓') + '</span>';
      if (window.lucide) window.lucide.createIcons();
    }
  }

  async function enableAutoAdhan() {
    unlockAudio();
    // Unlock HTMLAudio element within direct user gesture without revealing global player bar
    if (!state.audio.src && !state.currentTrack && !state.isPlaying) {
      try {
        isUnlockingAudio = true;
        state.audio.muted = true;
        state.audio.src = 'data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA';
        await state.audio.play();
        state.audio.pause();
        state.audio.currentTime = 0;
        state.audio.removeAttribute('src');
        state.audio.load();
        state.audio.muted = false;
      } catch (_) {
        state.audio.removeAttribute('src');
        state.audio.muted = false;
      } finally {
        isUnlockingAudio = false;
      }
    }
    if (window.NoorNative && window.NoorNative.enablePrayerNotifications) {
      try {
        const res = await window.NoorNative.enablePrayerNotifications(state.prayers);
        updateNotificationStatusUI(res);
      } catch (_) {}
    } else if ('Notification' in window && Notification.permission === 'default') {
      try { await Notification.requestPermission(); } catch (_) {}
    }
    updateAdhanArmBadge();
    showToast(state.lang === 'ar' ? 'تم تفعيل صوت الأذان التلقائي والتنبيهات ✓' : 'Auto-Adhan audio & alerts armed ✓');
  }

  function init() {
    applyTheme(state.theme);
    registerSW();
    initAudioEvents();
    renderDualDates();
    updatePrayerWidget();
    if (!localStorage.getItem('noor_location_set')) {
      autoDetectIpLocation();
    }
    setInterval(updatePrayerCountdown, 1000);
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) updatePrayerCountdown();
    });
    ['pointerdown', 'keydown'].forEach((ev) => {
      window.addEventListener(ev, unlockAudio, { once: true, passive: true });
    });
    const autoAzkarCb = document.getElementById('auto-azkar-toggle');
    if (autoAzkarCb) autoAzkarCb.checked = localStorage.getItem('noor_auto_azkar_reminder') === '1';
    const offlineLbl = document.getElementById('offline-pack-label');
    if (offlineLbl && localStorage.getItem('noor_offline_pack_ready') === '1') {
      offlineLbl.textContent = state.lang === 'ar' ? 'الحزمة جاهزة دون إنترنت ✓' : 'Offline Ready ✓';
    }
    initPwaInstall();
    applySepiaMode();
    if (window.NoorNative && window.NoorNative.isNative) {
      const lastCheck = Number(localStorage.getItem('noor_last_update_check') || 0);
      if (Date.now() - lastCheck > 43200000) {
        setTimeout(() => checkForAppUpdates(false), 2500);
      }
    }
    if (window.lucide) window.lucide.createIcons();
  }

  function renderDualDates() {
    const now = new Date();
    const locale = state.lang === 'fr' ? 'fr-FR' : (state.lang === 'en' ? 'en-US' : 'ar-SA');
    try {
      const hijri = new Intl.DateTimeFormat(`${locale}-u-ca-islamic-umalqura`, {
        day: 'numeric', month: 'long', year: 'numeric'
      }).format(now);
      const greg = new Intl.DateTimeFormat(locale, {
        day: 'numeric', month: 'long', year: 'numeric'
      }).format(now);
      document.querySelectorAll('#hijri-date-display').forEach((el) => {
        el.textContent = `${hijri}  |  ${greg}`;
      });
    } catch (_) {}
  }

  async function autoDetectIpLocation() {
    try {
      const res = await fetch('https://get.geojs.io/v1/ip/geo.json');
      const d = await res.json();
      if (d && d.latitude && d.longitude) {
        const label = [d.city, d.country].filter(Boolean).join(', ') || 'My Location';
        setCity(label, d.latitude, d.longitude, state.location.method);
      }
    } catch (_) {}
  }

  function registerSW() {
    if (window.NoorNative && window.NoorNative.isNative) {
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistrations()
          .then((regs) => regs.forEach((r) => r.unregister()))
          .catch(() => {});
      }
      if ('caches' in window) {
        caches.keys().then((keys) => keys.forEach((k) => caches.delete(k))).catch(() => {});
      }
      return;
    }
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('./sw.js').catch(() => {});
    }
  }

  function applyTheme(theme) {
    state.theme = theme;
    localStorage.setItem('noor_theme', theme);
    document.documentElement.classList.toggle('dark', theme === 'dark');
  }

  function toggleTheme() {
    applyTheme(state.theme === 'dark' ? 'light' : 'dark');
  }

  // --- Audio Player (Background + Media Session API) ---
  function initAudioEvents() {
    const bar = document.getElementById('global-audio-bar');
    const playBtn = document.getElementById('audio-play-btn');
    const progressEl = document.getElementById('audio-progress');

    state.audio.addEventListener('play', () => {
      if (isUnlockingAudio || !state.currentTrack || (state.audio.src || '').startsWith('data:audio/wav')) {
        return;
      }
      state.isPlaying = true;
      if (bar) bar.classList.remove('hidden');
      if (playBtn) playBtn.innerHTML = '<i data-lucide="pause" class="w-5 h-5"></i>';
      if (window.lucide) window.lucide.createIcons();
    });

    state.audio.addEventListener('pause', () => {
      if (isUnlockingAudio) return;
      state.isPlaying = false;
      if (playBtn) playBtn.innerHTML = '<i data-lucide="play" class="w-5 h-5"></i>';
      if (window.lucide) window.lucide.createIcons();
    });

    state.audio.addEventListener('timeupdate', () => {
      if (progressEl && state.audio.duration) {
        progressEl.style.width = ((state.audio.currentTime / state.audio.duration) * 100) + '%';
      }
    });

    state.audio.addEventListener('ended', () => {
      if (state.repeatTrack) {
        state.audio.currentTime = 0;
        state.audio.play();
      }
    });
  }

  function playTrack(url, title, speaker) {
    state.currentTrack = { url, title, speaker };
    state.audio.src = url;
    state.audio.play().catch(() => {});

    const titleEl = document.getElementById('audio-title');
    const speakerEl = document.getElementById('audio-speaker');
    const bar = document.getElementById('global-audio-bar');
    if (titleEl) titleEl.textContent = title;
    if (speakerEl) speakerEl.textContent = speaker;
    if (bar) bar.classList.remove('hidden');

    if ('mediaSession' in navigator) {
      navigator.mediaSession.metadata = new MediaMetadata({
        title: title,
        artist: speaker,
        album: 'NOOR Islamic Platform'
      });
    }
  }

  function togglePlay() {
    if (!state.audio.src || !state.currentTrack) return;
    if (state.audio.paused) state.audio.play();
    else state.audio.pause();
  }

  function setSpeed(speed) {
    state.audio.playbackRate = Number(speed) || 1;
  }

  function toggleRepeat() {
    state.repeatTrack = !state.repeatTrack;
    const btn = document.getElementById('audio-repeat-btn');
    if (btn) btn.classList.toggle('text-amber-400', state.repeatTrack);
  }

  function closeAudioPlayer() {
    state.audio.pause();
    state.audio.onended = null;
    state.audio.onerror = null;
    state.currentTrack = null;
    state.audio.removeAttribute('src');
    state.audio.load();
    state.isPlaying = false;
    if ('speechSynthesis' in window) {
      try { window.speechSynthesis.cancel(); } catch (_) {}
    }
    const bar = document.getElementById('global-audio-bar');
    if (bar) bar.classList.add('hidden');
  }

  // --- Prayer Times & Qibla ---
  async function updatePrayerWidget() {
    const { lat, lng, method } = state.location;
    // Instant local astronomical calculation
    state.prayers = window.NoorPrayer.calculate(lat, lng, method, new Date(), state.offsets);
    renderPrayerTimes();
    renderQibla();

    // Verify/sync with AlAdhan API when online
    try {
      const res = await fetch(`./api/index.php?route=prayer/times&lat=${lat}&lng=${lng}&method=${method}`);
      const json = await res.json();
      if (json.ok && json.data && json.data.timings) {
        const t = json.data.timings;
        state.prayers = {
          Fajr: t.Fajr.slice(0, 5),
          Sunrise: t.Sunrise.slice(0, 5),
          Dhuhr: t.Dhuhr.slice(0, 5),
          Asr: t.Asr.slice(0, 5),
          Maghrib: t.Maghrib.slice(0, 5),
          Isha: t.Isha.slice(0, 5)
        };
        if (json.data.date && json.data.date.hijri) {
          const h = json.data.date.hijri;
          const hijriEl = document.getElementById('hijri-date-display');
          if (hijriEl) {
            hijriEl.textContent = `${h.day} ${state.lang === 'ar' ? h.month.ar : h.month.en} ${h.year} هـ`;
          }
        }
        renderPrayerTimes();
      }
    } catch (_) {
      // Offline fallback already rendered
    }
  }

  function renderPrayerTimes() {
    if (!state.prayers) return;
    ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'].forEach((name) => {
      document.querySelectorAll(`[data-prayer-time="${name}"]`).forEach((el) => {
        el.textContent = state.prayers[name] || '--:--';
      });
    });
    const cityLabel = document.getElementById('current-city-label');
    if (cityLabel) cityLabel.textContent = state.location.city;
    if (window.NoorNative && window.NoorNative.scheduleNativePrayerNotifications) {
      window.NoorNative.scheduleNativePrayerNotifications(state.prayers);
    }
    updatePrayerCountdown();
  }

  function updatePrayerCountdown() {
    if (!state.prayers) return;
    const now = new Date();
    const order = ['Fajr', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];
    let nextName = 'Fajr';
    let nextDate = null;

    for (const name of order) {
      const [hh, mm] = (state.prayers[name] || '00:00').split(':').map(Number);
      const d = new Date(now);
      d.setHours(hh, mm, 0, 0);
      if (d > now) {
        nextName = name;
        nextDate = d;
        break;
      }
    }
    if (!nextDate) {
      const [hh, mm] = (state.prayers.Fajr || '05:00').split(':').map(Number);
      nextDate = new Date(now);
      nextDate.setDate(nextDate.getDate() + 1);
      nextDate.setHours(hh, mm, 0, 0);
    }

    const diffSec = Math.max(0, Math.floor((nextDate - now) / 1000));
    const h = String(Math.floor(diffSec / 3600)).padStart(2, '0');
    const m = String(Math.floor((diffSec % 3600) / 60)).padStart(2, '0');
    const s = String(diffSec % 60).padStart(2, '0');

    const nextNameEl = document.getElementById('next-prayer-name');
    const nextTimeEl = document.getElementById('next-prayer-time');
    const countdownEl = document.getElementById('next-prayer-countdown');
    const localized = window.NOOR_I18N ? (window.NOOR_I18N[nextName.toLowerCase()] || nextName) : nextName;

    if (nextNameEl) nextNameEl.textContent = localized;
    if (nextTimeEl) nextTimeEl.textContent = state.prayers[nextName];
    if (countdownEl) countdownEl.textContent = `${h}:${m}:${s}`;

    // Automatic Prayer Time Adhan Trigger (once per prayer per day, 2-minute catch-up window for throttled tabs)
    const nowSec = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();
    const todayKey = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    for (const pName of order) {
      const parts = (state.prayers[pName] || '').split(':').map(Number);
      if (parts.length < 2 || isNaN(parts[0]) || isNaN(parts[1])) continue;
      const pSec = parts[0] * 3600 + parts[1] * 60;
      if (nowSec >= pSec && nowSec < pSec + 120) {
        const firedKey = `noor_adhan_fired_${todayKey}_${pName}`;
        if (!localStorage.getItem(firedKey)) {
          localStorage.setItem(firedKey, '1');
          triggerAdhanAlert(pName);
        }
      }
    }

    // Scheduled Auto Morning (Fajr) & Evening (Maghrib) Azkar Reminder (2-min window)
    if (localStorage.getItem('noor_auto_azkar_reminder') === '1') {
      const checkPeriod = (timeStr, keyPrefix, period) => {
        const pts = (timeStr || '').split(':').map(Number);
        if (pts.length < 2 || isNaN(pts[0])) return;
        const tSec = pts[0] * 3600 + pts[1] * 60;
        if (nowSec >= tSec && nowSec < tSec + 120) {
          const k = `noor_azkar_rem_${keyPrefix}_${todayKey}`;
          if (!localStorage.getItem(k)) {
            localStorage.setItem(k, '1');
            triggerAzkarReminder(period);
          }
        }
      };
      checkPeriod(state.prayers.Fajr, 'morning', 'morning');
      checkPeriod(state.prayers.Maghrib, 'evening', 'evening');
    }
  }

  function playAdhanAudioChain(urls, localized) {
    const noticeEl = document.getElementById('adhan-audio-blocked-msg');
    const duaBox = document.getElementById('adhan-post-dua-box');
    const playDua = () => {
      if (duaBox) duaBox.classList.add('ring-2', 'ring-amber-400');
      const postDua = 'اللَّهُمَّ رَبَّ هَذِهِ الدَّعْوَةِ التَّامَّةِ، وَالصَّلَاةِ الْقَائِمَةِ، آتِ مُحَمَّدًا الْوَسِيلَةَ وَالْفَضِيلَةَ، وَابْعَثْهُ مَقَامًا مَحْمُودًا الَّذِي وَعَدْتَهُ';
      speakText(postDua, 'ar');
    };

    const tryNext = (idx) => {
      if (idx >= urls.length) {
        state.audio.onerror = null;
        state.audio.onended = null;
        speakText('الله أكبر الله أكبر، أشهد أن لا إله إلا الله، أشهد أن محمداً رسول الله، حي على الصلاة، حي على الفلاح، الله أكبر الله أكبر، لا إله إلا الله', 'ar');
        return;
      }
      lastAdhanAudioUrl = urls[idx];
      state.audio.onerror = () => tryNext(idx + 1);
      state.audio.onended = playDua;
      state.currentTrack = { url: urls[idx], title: `أذان ${localized}`, speaker: 'NOOR Prayer Alert' };
      const titleEl = document.getElementById('audio-title');
      const speakerEl = document.getElementById('audio-speaker');
      if (titleEl) titleEl.textContent = state.currentTrack.title;
      if (speakerEl) speakerEl.textContent = state.currentTrack.speaker;
      state.audio.muted = false;
      state.audio.src = urls[idx];
      const p = state.audio.play();
      if (p && typeof p.then === 'function') {
        p.then(() => {
          if (noticeEl) noticeEl.classList.add('hidden');
        }).catch(() => {
          if (noticeEl) noticeEl.classList.remove('hidden');
        });
      }
    };
    tryNext(0);
  }

  function replayAdhanAudio() {
    unlockAudio();
    const fallbackUrls = [
      localStorage.getItem('noor_adhan_url') || 'https://www.islamcan.com/audio/adhan/azan1.mp3',
      'https://www.islamcan.com/audio/adhan/azan2.mp3',
      'https://www.islamcan.com/audio/adhan/azan3.mp3'
    ];
    playAdhanAudioChain(fallbackUrls, document.getElementById('adhan-modal-prayer')?.textContent || 'الأذان');
  }

  function triggerAdhanAlert(prayerKey) {
    const modal = document.getElementById('adhan-alert-modal');
    const titleEl = document.getElementById('adhan-modal-prayer');
    const duaBox = document.getElementById('adhan-post-dua-box');
    const noticeEl = document.getElementById('adhan-audio-blocked-msg');
    const localized = window.NOOR_I18N ? (window.NOOR_I18N[prayerKey.toLowerCase()] || prayerKey) : prayerKey;

    if (titleEl) {
      titleEl.textContent = state.lang === 'fr'
        ? `C'est l'heure de la prière : ${localized}`
        : (state.lang === 'en' ? `Time for ${localized} Prayer` : `حان الآن موعد صلاة ${localized}`);
    }
    if (duaBox) duaBox.classList.remove('ring-2', 'ring-amber-400');
    if (noticeEl) noticeEl.classList.add('hidden');
    if (modal) modal.classList.remove('hidden');
    if (window.lucide) window.lucide.createIcons();
    navigator.vibrate?.([300, 150, 300]);

    if ('Notification' in window && Notification.permission === 'granted') {
      new Notification('NOOR | منصة نور', {
        body: titleEl ? titleEl.textContent : `Prayer: ${localized}`,
        icon: './assets/icons/icon-192.png'
      });
    }

    const savedUrl = localStorage.getItem('noor_adhan_url');
    const fallbackUrls = [
      savedUrl || 'https://www.islamcan.com/audio/adhan/azan1.mp3',
      'https://www.islamcan.com/audio/adhan/azan2.mp3',
      'https://www.islamcan.com/audio/adhan/azan3.mp3'
    ].filter((u, i, arr) => u && arr.indexOf(u) === i);
    playAdhanAudioChain(fallbackUrls, localized);
  }

  function closeAdhanAlert() {
    const modal = document.getElementById('adhan-alert-modal');
    if (modal) modal.classList.add('hidden');
    state.audio.pause();
    if ('speechSynthesis' in window) window.speechSynthesis.cancel();
  }

  function renderQibla() {
    const deg = window.NoorPrayer.qiblaBearing(state.location.lat, state.location.lng);
    const degEl = document.getElementById('qibla-degrees');
    const needle = document.getElementById('qibla-needle');
    if (degEl) degEl.textContent = `${deg.toFixed(1)}°`;
    if (needle) needle.style.transform = `rotate(${deg}deg)`;
  }

  function setOffsets(offsets) {
    state.offsets = {
      fajr: Number(offsets.fajr || 0),
      dhuhr: Number(offsets.dhuhr || 0),
      asr: Number(offsets.asr || 0),
      maghrib: Number(offsets.maghrib || 0),
      isha: Number(offsets.isha || 0)
    };
    localStorage.setItem('noor_offsets', JSON.stringify(state.offsets));
    updatePrayerWidget();
  }

  function setCity(city, lat, lng, method) {
    state.location = { city, lat: Number(lat), lng: Number(lng), method: Number(method || state.location.method) };
    localStorage.setItem('noor_location', JSON.stringify(state.location));
    localStorage.setItem('noor_location_set', '1');
    const st = document.getElementById('location-status');
    if (st) st.textContent = `${city} (${Number(lat).toFixed(2)}, ${Number(lng).toFixed(2)})`;
    updatePrayerWidget();
  }

  async function resolveCityName(lat, lng) {
    try {
      const res = await fetch(`./api/index.php?route=geo/reverse&lat=${lat}&lng=${lng}`);
      const json = await res.json();
      if (json.ok && json.data && json.data.address) {
        const a = json.data.address;
        const city = a.city || a.town || a.village || a.state || 'Location';
        const country = a.country || '';
        return country ? `${city}, ${country}` : city;
      }
    } catch (_) {}
    return `${lat.toFixed(2)}, ${lng.toFixed(2)}`;
  }

  async function detectLocation() {
    const st = document.getElementById('location-status');
    if (st) st.textContent = state.lang === 'ar' ? 'جاري تحديد الموقع...' : 'Detecting...';

    const fallbackToIp = async () => {
      try {
        const res = await fetch('https://get.geojs.io/v1/ip/geo.json');
        const d = await res.json();
        if (d && d.latitude && d.longitude) {
          const label = [d.city, d.country].filter(Boolean).join(', ') || 'IP Location';
          setCity(label, d.latitude, d.longitude, state.location.method);
          return;
        }
      } catch (_) {}
      if (st) st.textContent = state.lang === 'ar' ? 'يرجى اختيار المدينة يدوياً أو من البحث' : 'Please select city manually';
    };

    if (!navigator.geolocation) {
      await fallbackToIp();
      return;
    }

    navigator.geolocation.getCurrentPosition(
      async (pos) => {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        const label = await resolveCityName(lat, lng);
        setCity(label, lat, lng, state.location.method);
      },
      async () => {
        await fallbackToIp();
      },
      { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
    );
  }

  function updateNotificationStatusUI(info) {
    const statusEl = document.getElementById('notif-status');
    const settingsStatusEl = document.getElementById('settings-notif-status');
    if (!info) return;
    let msg = '';
    if (info.display === 'granted') {
      const cnt = Number(info.scheduledCount || info.pendingCount || 0);
      if (info.exactAlarm === 'denied') {
        msg = state.lang === 'ar'
          ? `الإشعارات مفعّلة، يرجى السماح بالمنبه الدقيق من إعدادات النظام (${cnt} إشعار مجدول)`
          : `Notifications enabled, please allow exact alarms in system settings (${cnt} scheduled)`;
      } else {
        msg = state.lang === 'ar'
          ? `مفعّلة ✓ (${cnt || 35} إشعار صلاة مجدول للأيام القادمة)`
          : `Enabled ✓ (${cnt || 35} prayer alerts scheduled)`;
      }
    } else if (info.display === 'denied') {
      msg = state.lang === 'ar'
        ? 'تم رفض إذن الإشعارات — يرجى تفعيله من إعدادات التطبيق في الهاتف'
        : 'Notifications denied — enable in device app settings';
    } else {
      msg = String(info.display || '');
    }
    if (statusEl) statusEl.textContent = msg;
    if (settingsStatusEl) settingsStatusEl.textContent = msg;
  }

  async function requestNotificationPermission() {
    if (window.NoorNative && window.NoorNative.enablePrayerNotifications) {
      const res = await window.NoorNative.enablePrayerNotifications(state.prayers);
      updateNotificationStatusUI(res);
      if (res && res.display === 'granted') {
        showToast(state.lang === 'ar'
          ? `تم تفعيل وجدولة ${res.scheduledCount || 35} إشعار صلاة لـ 7 أيام ✓`
          : `Prayer alerts scheduled (${res.scheduledCount || 35}) ✓`);
      } else {
        showToast(state.lang === 'ar'
          ? 'يرجى السماح بالإشعارات من إعدادات الهاتف'
          : 'Please allow notifications in phone settings');
      }
      return;
    }

    if (!('Notification' in window)) {
      alert('Notifications are not supported in this browser.');
      return;
    }
    const perm = await Notification.requestPermission();
    const statusEl = document.getElementById('notif-status');
    if (statusEl) statusEl.textContent = perm;
    if (perm === 'granted') {
      new Notification('NOOR | منصة نور', {
        body: state.lang === 'ar' ? 'تم تفعيل تنبيهات مواقيت الصلاة بنجاح' : 'Prayer notifications enabled!',
        icon: './assets/icons/icon-192.png'
      });
    }
  }

  async function testPrayerNotification() {
    if (window.NoorNative && window.NoorNative.testPrayerNotification) {
      const res = await window.NoorNative.testPrayerNotification();
      if (res && res.ok) {
        showToast(state.lang === 'ar' ? 'سيصلك إشعار تجريبي خلال ثانيتين ✓' : 'Test notification will arrive in 2s ✓');
      } else {
        showToast(state.lang === 'ar' ? 'تعذر الإرسال: يرجى منح إذن الإشعارات للتطبيق' : 'Permission required for notifications');
      }
      return;
    }
    await requestNotificationPermission();
  }

  // --- Quran Reader ---
  async function loadSurahs() {
    const listEl = document.getElementById('quran-surah-list');
    if (!listEl) return;
    let surahs = [];
    try {
      const res = await fetch('./api/index.php?route=quran/surahs');
      const json = await res.json();
      surahs = json.data || [];
    } catch (_) {}
    if (!surahs.length) {
      const dbPath = (location.pathname.includes('/fr/') || location.pathname.includes('/en/'))
        ? '../database/surahs114.json'
        : './database/surahs114.json';
      try {
        const resLocal = await fetch(dbPath);
        surahs = await resLocal.json();
      } catch (_) {}
    }
    state.surahs = Array.isArray(surahs) ? surahs : [];
    renderSurahList(state.surahs);
    loadSurah(state.currentSurahId);
  }

  function renderSurahList(list) {
    const listEl = document.getElementById('quran-surah-list');
    if (!listEl) return;
    listEl.innerHTML = list.map((s) => `
      <button onclick="NoorApp.loadSurah(${s.number})"
        class="w-full text-start px-3 py-2.5 rounded-xl border border-transparent hover:border-emerald-600/30 hover:bg-emerald-500/10 transition flex items-center justify-between ${s.number === state.currentSurahId ? 'noor-nav-active' : ''}">
        <div class="flex items-center gap-2.5">
          <span class="w-7 h-7 rounded-full bg-emerald-900/10 dark:bg-emerald-400/10 text-xs font-bold flex items-center justify-center">${s.number}</span>
          <div>
            <div class="font-bold text-sm">${state.lang === 'ar' ? s.name : s.englishName}</div>
            <div class="text-xs opacity-70">${s.englishNameTranslation || ''}</div>
          </div>
        </div>
        <span class="text-xs opacity-70">${s.numberOfAyahs}</span>
      </button>
    `).join('');
  }

  function filterSurahs(q) {
    const term = q.trim().toLowerCase();
    const filtered = state.surahs.filter((s) =>
      s.name.toLowerCase().includes(term) ||
      s.englishName.toLowerCase().includes(term) ||
      String(s.number) === term
    );
    renderSurahList(filtered);
  }

  async function loadSurah(id) {
    state.currentSurahId = Number(id);
    localStorage.setItem('noor_last_surah', String(id));
    renderSurahList(state.surahs);

    const readerEl = document.getElementById('quran-reader-content');
    if (!readerEl) return;
    readerEl.innerHTML = `<div class="py-16 text-center text-sm opacity-70">${state.lang === 'ar' ? 'جاري تحميل السورة والتفسير...' : 'Loading Surah...'}</div>`;

    let json = null;
    try {
      const res = await fetch(`./api/index.php?route=quran/surah&id=${id}&lang=${state.lang}`);
      json = await res.json();
    } catch (_) {}

    // If PHP server couldn't reach external API (e.g. sandbox), fetch directly from AlQuran Cloud CORS API
    if (!json || !json.ok || !json.uthmani || Number(json.uthmani.number) !== Number(id)) {
      try {
        const transEdition = state.lang === 'fr' ? 'fr.hamidullah' : 'en.sahih';
        const directRes = await fetch(`https://api.alquran.cloud/v1/surah/${id}/editions/quran-uthmani,ar.muyassar,${transEdition}`);
        const directJson = await directRes.json();
        if (directJson && directJson.data && directJson.data[0]) {
          json = {
            ok: true,
            uthmani: directJson.data[0],
            tafsir: directJson.data[1] || null,
            translation: directJson.data[2] || null
          };
        }
      } catch (_) {}
    }

    if (!json || !json.uthmani) {
      try {
        const offlineMap = JSON.parse(localStorage.getItem('noor_offline_surahs') || '{}');
        if (offlineMap[String(id)]) json = offlineMap[String(id)];
      } catch (_) {}
    }

    if (!json || !json.uthmani) {
      readerEl.innerHTML = `<div class="py-12 text-center text-sm text-red-600">${state.lang === 'ar' ? 'تعذر تحميل السورة. تأكد من اتصالك بالإنترنت أو حمّل حزمة العمل دون إنترنت.' : 'Unable to load Surah. Check your connection or download Offline Pack.'}</div>`;
      return;
    }

    state.lastSurahData = json;
    renderSurahReader();
  }

  function toggleMushafMode() {
    state.mushafMode = !state.mushafMode;
    localStorage.setItem('noor_mushaf_mode', state.mushafMode ? '1' : '0');
    renderSurahReader();
  }

  function renderSurahReader() {
    const readerEl = document.getElementById('quran-reader-content');
    const json = state.lastSurahData;
    if (!readerEl || !json || !json.uthmani || !json.uthmani.ayahs) return;

    const u = json.uthmani;
    const taf = json.tafsir;
    const tr = json.translation;
    const id = u.number || state.currentSurahId;

    const headerHtml = `
      <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-emerald-900/10 dark:border-amber-500/20">
        <div>
          <h3 class="text-2xl font-bold font-quran text-emerald-900 dark:text-amber-300">${u.name}</h3>
          <p class="text-xs opacity-75">${u.englishName || ''} • ${u.ayahs.length} ${window.NOOR_I18N?.ayahs || ''}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <button onclick="NoorApp.toggleMushafMode()" class="px-3.5 py-2 rounded-xl border border-amber-500/40 text-xs font-bold hover:bg-amber-500/10 flex items-center gap-1.5">
            <i data-lucide="${state.mushafMode ? 'list' : 'book-open'}" class="w-4 h-4 text-amber-600"></i>
            <span>${state.mushafMode ? (state.lang === 'ar' ? 'وضع التفسير' : 'Tafsir View') : (state.lang === 'ar' ? 'وضع المصحف' : 'Mushaf View')}</span>
          </button>
          <button onclick="NoorApp.playCurrentSurah()" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-semibold flex items-center gap-2">
            <i data-lucide="play" class="w-4 h-4"></i>
            <span>${window.NOOR_I18N?.play_surah || 'Play'}</span>
          </button>
        </div>
      </div>
    `;

    const bismillah = id !== 1 && id !== 9
      ? `<div class="text-center font-quran text-2xl md:text-3xl text-emerald-900 dark:text-amber-200 py-3 mb-4 border-b border-amber-500/20">بِسْمِ ٱللَّهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ</div>`
      : '';

    let bodyHtml = '';
    if (state.mushafMode) {
      const continuousAyahs = u.ayahs.map((a, idx) => `<span onclick="NoorApp.inspectCurrentAyah(${idx})" class="cursor-pointer hover:bg-amber-500/15 rounded px-1 transition" title="${state.lang === 'ar' ? 'اضغط لمعاني الكلمات وأسباب النزول والمشاركة' : 'Click for meaning & share'}">${a.text} <span class="ayah-badge">${a.numberInSurah}</span></span>`).join(' ');
      bodyHtml = `
        <div class="p-5 md:p-8 rounded-3xl border-4 border-double border-amber-500/45 bg-[#FAF8F1] dark:bg-[#0F1E19] shadow-inner">
          ${bismillah}
          <p class="font-quran text-2xl md:text-3xl leading-[2.6] text-start text-emerald-950 dark:text-amber-50" dir="rtl">
            ${continuousAyahs}
          </p>
        </div>
      `;
    } else {
      bodyHtml = bismillah + u.ayahs.map((a, idx) => {
        const tafText = taf && taf.ayahs && taf.ayahs[idx] ? taf.ayahs[idx].text : '';
        const trText = tr && tr.ayahs && tr.ayahs[idx] ? tr.ayahs[idx].text : '';
        return `
          <div class="py-5 border-b border-emerald-900/10 dark:border-white/10 space-y-2.5">
            <p onclick="NoorApp.inspectCurrentAyah(${idx})" class="cursor-pointer hover:text-emerald-700 dark:hover:text-amber-300 transition font-quran text-2xl md:text-3xl leading-loose text-right text-emerald-950 dark:text-amber-50" dir="rtl">
              ${a.text}
              <span class="ayah-badge">${a.numberInSurah}</span>
            </p>
            ${tafText ? `<div class="p-3 rounded-xl bg-emerald-900/5 dark:bg-white/5 text-xs md:text-sm leading-relaxed opacity-90" dir="rtl"><strong class="text-emerald-800 dark:text-amber-300">${window.NOOR_I18N?.tafsir || 'التفسير'}:</strong> ${tafText}</div>` : ''}
            ${trText && state.lang !== 'ar' ? `<p class="text-sm opacity-80 leading-relaxed">${trText}</p>` : ''}
            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs font-bold">
              <button type="button" onclick="NoorApp.inspectCurrentAyah(${idx})" class="px-3 py-1.5 rounded-lg bg-amber-500/15 text-amber-800 dark:text-amber-300 hover:bg-amber-500 hover:text-emerald-950 transition flex items-center gap-1">
                <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                <span>${state.lang === 'ar' ? 'المعاني وأسباب النزول' : 'Meanings & Tafsir'}</span>
              </button>
              <button type="button" onclick="NoorApp.shareCurrentAyah(${idx}, 'whatsapp')" class="px-3 py-1.5 rounded-lg bg-emerald-700/10 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-700 hover:text-white transition flex items-center gap-1">
                <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                <span>WhatsApp</span>
              </button>
              <button type="button" onclick="NoorApp.shareCurrentAyah(${idx}, 'telegram')" class="px-3 py-1.5 rounded-lg bg-sky-600/10 text-sky-700 dark:text-sky-300 hover:bg-sky-600 hover:text-white transition flex items-center gap-1">
                <i data-lucide="send" class="w-3.5 h-3.5"></i>
                <span>Telegram</span>
              </button>
              <button type="button" onclick="NoorApp.shareCurrentAyah(${idx}, 'copy')" class="px-3 py-1.5 rounded-lg bg-emerald-900/5 dark:bg-white/10 hover:bg-emerald-900/15 transition flex items-center gap-1">
                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                <span>${state.lang === 'ar' ? 'نسخ' : 'Copy'}</span>
              </button>
            </div>
          </div>
        `;
      }).join('');
    }

    readerEl.innerHTML = headerHtml + bodyHtml;
    if (window.lucide) window.lucide.createIcons();
  }

  function playCurrentSurah() {
    const reciterSelect = document.getElementById('quran-reciter-select');
    const reciter = reciterSelect ? reciterSelect.value : state.currentReciter;
    state.currentReciter = reciter;
    localStorage.setItem('noor_reciter', reciter);
    const padded = String(state.currentSurahId).padStart(3, '0');
    const url = `https://download.quranicaudio.com/quran/${reciter}/${padded}.mp3`;
    playTrack(url, `Surah #${state.currentSurahId}`, reciter.replace(/_/g, ' '));
  }

  async function searchCityWorldwide(query) {
    const resultsEl = document.getElementById('worldwide-city-results');
    if (!resultsEl) return;
    if (!query || query.trim().length < 2) {
      resultsEl.innerHTML = '';
      return;
    }
    resultsEl.innerHTML = '<div class="text-xs opacity-60 p-2">...</div>';
    try {
      const res = await fetch(`./api/index.php?route=geo/search&q=${encodeURIComponent(query.trim())}`);
      const json = await res.json();
      const places = json.data || [];
      if (!places.length) {
        resultsEl.innerHTML = `<div class="text-xs opacity-60 p-2">${state.lang === 'ar' ? 'لا توجد نتائج' : 'No results'}</div>`;
        return;
      }
      resultsEl.innerHTML = places.map((p) => {
        const label = p.display_name.split(',').slice(0, 2).join(', ');
        return `
          <button type="button" onclick="NoorApp.setCity('${label.replace(/'/g, '')}', ${p.lat}, ${p.lon}); document.getElementById('worldwide-city-results').innerHTML='';"
                  class="w-full text-start px-3 py-2.5 rounded-xl hover:bg-emerald-700/10 text-xs font-semibold flex items-center justify-between border-b border-emerald-900/5">
            <span>${p.display_name}</span>
            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-700 shrink-0"></i>
          </button>
        `;
      }).join('');
      if (window.lucide) window.lucide.createIcons();
    } catch (_) {
      resultsEl.innerHTML = '';
    }
  }

  function speakText(text, langOverride) {
    if (!text) return;
    const l = langOverride || state.lang || 'ar';
    // Replace periods with Arabic comma/space so non-Arabic TTS never says "point"
    const clean = text.replace(/\./g, '، ').replace(/\s+/g, ' ').trim();
    const chunks = clean.match(/.{1,150}(\s|$)/g) || [clean];

    if ('speechSynthesis' in window) {
      const voices = window.speechSynthesis.getVoices();
      const matchedVoice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith(l));
      // ONLY use speechSynthesis if an explicit voice for this language exists (prevents French voice reading Arabic as "point")
      if (matchedVoice) {
        window.speechSynthesis.cancel();
        const utter = new SpeechSynthesisUtterance(clean);
        utter.voice = matchedVoice;
        utter.lang = matchedVoice.lang;
        utter.rate = 0.92;

        let started = false;
        const watchdog = setTimeout(() => {
          if (!started) {
            window.speechSynthesis.cancel();
            playExternalTts(chunks, l);
          }
        }, 700);

        utter.onstart = () => { started = true; clearTimeout(watchdog); };
        utter.onerror = () => { clearTimeout(watchdog); if (!started) playExternalTts(chunks, l); };

        setTimeout(() => {
          window.speechSynthesis.resume();
          window.speechSynthesis.speak(utter);
        }, 50);
        return;
      }
    }

    playExternalTts(chunks, l);
  }

  function playExternalTts(chunks, l, i = 0) {
    if (i >= chunks.length) return;
    const chunkText = chunks[i].trim();
    const gtxUrl = `https://translate.google.com/translate_tts?ie=UTF-8&client=tw-ob&tl=${l}&q=${encodeURIComponent(chunkText)}`;
    const voice = l === 'ar' ? 'Zeina' : (l === 'fr' ? 'Celine' : 'Joanna');
    const seUrl = `https://api.streamelements.com/kappa/v2/speech?voice=${voice}&text=${encodeURIComponent(chunkText)}`;

    const bar = document.getElementById('global-audio-bar');
    const titleEl = document.getElementById('audio-title');
    const speakerEl = document.getElementById('audio-speaker');
    const trackTitle = chunkText.slice(0, 45) + (chunkText.length > 45 ? '...' : '');
    state.currentTrack = { url: gtxUrl, title: trackTitle, speaker: 'NOOR Audio Reader' };
    if (bar) bar.classList.remove('hidden');
    if (titleEl) titleEl.textContent = trackTitle;
    if (speakerEl) speakerEl.textContent = 'NOOR Audio Reader';

    let triedFallback = false;
    state.audio.onended = () => playExternalTts(chunks, l, i + 1);
    state.audio.onerror = () => {
      if (!triedFallback) {
        triedFallback = true;
        state.audio.onerror = () => {
          state.audio.onerror = null;
          if (speakerEl) speakerEl.textContent = l === 'ar' ? 'يرجى تثبيت الصوت العربي في النظام' : 'Audio TTS unavailable';
        };
        state.audio.src = seUrl;
        state.audio.play().catch(() => {});
      }
    };
    state.audio.src = gtxUrl;
    state.audio.play().catch(() => {});
  }

  async function saveBookmark(surahId, ayahNumber) {
    localStorage.setItem('noor_bookmark', JSON.stringify({ surahId, ayahNumber }));
    try {
      await fetch('./api/index.php?route=user/bookmark', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ surah_id: surahId, ayah_number: ayahNumber })
      });
    } catch (_) {}
    alert(state.lang === 'ar' ? 'تم حفظ الموضع في المفضلة' : 'Bookmark saved!');
  }

  // --- Azkar Counter ---
  function incrementZikr(id, target) {
    const key = `noor_zikr_${new Date().toISOString().slice(0, 10)}_${id}`;
    let count = Number(localStorage.getItem(key) || 0);
    if (count < target) {
      count += 1;
      localStorage.setItem(key, String(count));
    }
    const el = document.getElementById(`zikr-count-${id}`);
    if (el) el.textContent = `${count} / ${target}`;
    const btn = document.getElementById(`zikr-btn-${id}`);
    if (btn && count >= target) {
      btn.classList.add('bg-emerald-700', 'text-white');
    }
  }

  function resetZikr(id, target) {
    const key = `noor_zikr_${new Date().toISOString().slice(0, 10)}_${id}`;
    localStorage.setItem(key, '0');
    const el = document.getElementById(`zikr-count-${id}`);
    if (el) el.textContent = `0 / ${target}`;
    const btn = document.getElementById(`zikr-btn-${id}`);
    if (btn) btn.classList.remove('bg-emerald-700', 'text-white');
  }

  // --- Admin DB Init ---
  async function initDatabase() {
    const out = document.getElementById('db-init-result');
    if (out) out.textContent = '...';
    const res = await fetch('./api/index.php?route=admin/init-db', { method: 'POST' });
    const json = await res.json();
    if (out) out.textContent = json.message || (json.ok ? 'OK' : 'Error');
    if (json.ok) setTimeout(() => location.reload(), 1000);
  }

  let hifzActive = false;

  function startHifzLoop() {
    const fromAyah = Math.max(1, Number(document.getElementById('hifz-from')?.value || 1));
    const toAyah = Math.max(fromAyah, Number(document.getElementById('hifz-to')?.value || fromAyah));
    const maxRepeats = Math.max(1, Number(document.getElementById('hifz-repeat')?.value || 3));
    const statusEl = document.getElementById('hifz-status');

    hifzActive = true;
    let curAyah = fromAyah;
    let curRepeat = 1;
    const surah3 = String(state.currentSurahId).padStart(3, '0');

    const playNext = () => {
      if (!hifzActive) return;
      const ayah3 = String(curAyah).padStart(3, '0');
      const url = `https://everyayah.com/data/Alafasy_128kbps/${surah3}${ayah3}.mp3`;
      if (statusEl) statusEl.textContent = `آية ${curAyah} (${curRepeat}/${maxRepeats === 999 ? '∞' : maxRepeats})`;

      state.audio.onended = () => {
        if (!hifzActive) return;
        if (curAyah < toAyah) {
          curAyah++;
        } else if (curRepeat < maxRepeats) {
          curRepeat++;
          curAyah = fromAyah;
        } else {
          stopHifzLoop();
          return;
        }
        playNext();
      };
      playTrack(url, `سورة ${state.currentSurahId} — آية ${curAyah}`, `Hifz Loop (${curRepeat}x)`);
    };

    playNext();
  }

  function stopHifzLoop() {
    hifzActive = false;
    state.audio.onended = null;
    state.audio.pause();
    const statusEl = document.getElementById('hifz-status');
    if (statusEl) statusEl.textContent = '';
  }

  function changeQuranFont(delta) {
    const cur = Number(localStorage.getItem('noor_quran_font') || 26);
    const next = Math.min(40, Math.max(18, cur + delta));
    localStorage.setItem('noor_quran_font', String(next));
    document.querySelectorAll('#quran-reader-content .font-quran').forEach((el) => {
      el.style.fontSize = next + 'px';
    });
  }

  function showToast(msg) {
    let t = document.getElementById('noor-toast');
    if (!t) {
      t = document.createElement('div');
      t.id = 'noor-toast';
      t.className = 'fixed bottom-24 left-1/2 -translate-x-1/2 z-[90] px-5 py-2.5 rounded-2xl bg-emerald-900 text-amber-200 border border-amber-400/40 shadow-2xl text-xs font-extrabold transition';
      document.body.appendChild(t);
    }
    t.textContent = msg;
    t.classList.remove('hidden');
    clearTimeout(window._noorToastTimer);
    window._noorToastTimer = setTimeout(() => t.classList.add('hidden'), 2800);
  }

  function shareText(platform, rawText) {
    const text = `${rawText}\n\n— NOOR | منصة نور الإسلامية`;
    if (platform === 'whatsapp') {
      window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank', 'noopener');
    } else if (platform === 'telegram') {
      window.open(`https://t.me/share/url?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent(text)}`, '_blank', 'noopener');
    } else {
      navigator.clipboard?.writeText(text).then(
        () => showToast(state.lang === 'ar' ? 'تم النسخ للمشاركة' : 'Copied!'),
        () => showToast(state.lang === 'ar' ? 'تم تحديد النص' : 'Copied!')
      );
    }
  }

  function inspectCurrentAyah(idx) {
    const json = state.lastSurahData;
    if (!json || !json.uthmani || !json.uthmani.ayahs[idx]) return;
    const u = json.uthmani;
    const a = u.ayahs[idx];
    const tafText = json.tafsir?.ayahs?.[idx]?.text || '';
    openAyahModal(u.number || state.currentSurahId, a.numberInSurah, u.name, a.text, tafText, a.number || 0);
  }

  function shareCurrentAyah(idx, platform) {
    const json = state.lastSurahData;
    if (!json || !json.uthmani || !json.uthmani.ayahs[idx]) return;
    const u = json.uthmani;
    const a = u.ayahs[idx];
    shareText(platform, `﴿${a.text}﴾ [${u.name}: ${a.numberInSurah}]`);
  }

  async function openAyahModal(surahNum, ayahNum, surahName, ayahText, initialTafsir, globalAyahNum) {
    let modal = document.getElementById('noor-ayah-modal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'noor-ayah-modal';
      modal.className = 'fixed inset-0 z-[80] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm';
      document.body.appendChild(modal);
    }
    modal.classList.remove('hidden');
    const shareStr = `﴿${ayahText}﴾ [${surahName}: ${ayahNum}]`;
    modal.innerHTML = `
      <div class="noor-card w-full max-w-xl rounded-3xl p-6 space-y-4 shadow-2xl border border-amber-500/35 relative max-h-[88vh] overflow-y-auto">
        <button type="button" onclick="NoorApp.closeAyahModal()" class="absolute top-4 end-4 p-2 rounded-full bg-emerald-900/10 dark:bg-white/10 hover:bg-emerald-900/20">
          <i data-lucide="x" class="w-4 h-4"></i>
        </button>
        <div class="text-xs font-extrabold text-amber-700 dark:text-amber-300">${surahName} — آية ${ayahNum}</div>
        <p class="font-quran text-2xl sm:text-3xl leading-loose text-right text-emerald-950 dark:text-amber-50" dir="rtl">${ayahText}</p>
        <div class="space-y-2.5 text-xs sm:text-sm">
          <div class="p-3.5 rounded-2xl bg-emerald-900/5 dark:bg-white/5 space-y-1">
            <div class="font-extrabold text-emerald-800 dark:text-amber-300">${state.lang === 'ar' ? 'التفسير الميسر' : 'Simplified Tafsir'}</div>
            <p id="ayah-modal-muyassar" class="leading-relaxed opacity-90" dir="rtl">${initialTafsir || '...'}</p>
          </div>
          <div class="p-3.5 rounded-2xl bg-amber-500/10 border border-amber-500/20 space-y-1">
            <div class="font-extrabold text-amber-800 dark:text-amber-300">${state.lang === 'ar' ? 'تفسير الجلالين والمعاني وسياق النزول' : 'Word Meanings & Jalalayn Context'}</div>
            <p id="ayah-modal-jalalayn" class="leading-relaxed opacity-90" dir="rtl">${state.lang === 'ar' ? 'جارٍ تحميل المعاني والبيان...' : 'Loading context...'}</p>
          </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-emerald-900/10 dark:border-white/10 text-xs font-bold">
          ${globalAyahNum ? `<button type="button" id="ayah-modal-audio-btn" class="px-3.5 py-2 rounded-xl bg-emerald-800 text-white flex items-center gap-1.5"><i data-lucide="volume-2" class="w-4 h-4"></i><span>${state.lang === 'ar' ? 'تلاوة الآية' : 'Play Ayah'}</span></button>` : ''}
          <button type="button" id="ayah-modal-wa-btn" class="px-3.5 py-2 rounded-xl bg-emerald-700/15 text-emerald-800 dark:text-emerald-300 flex items-center gap-1.5"><i data-lucide="share-2" class="w-4 h-4"></i><span>WhatsApp</span></button>
          <button type="button" id="ayah-modal-tg-btn" class="px-3.5 py-2 rounded-xl bg-sky-600/15 text-sky-700 dark:text-sky-300 flex items-center gap-1.5"><i data-lucide="send" class="w-4 h-4"></i><span>Telegram</span></button>
          <button type="button" id="ayah-modal-cp-btn" class="px-3.5 py-2 rounded-xl bg-amber-500/15 text-amber-800 dark:text-amber-300 flex items-center gap-1.5"><i data-lucide="copy" class="w-4 h-4"></i><span>${state.lang === 'ar' ? 'نسخ' : 'Copy'}</span></button>
        </div>
      </div>`;
    document.getElementById('ayah-modal-wa-btn').onclick = () => shareText('whatsapp', shareStr);
    document.getElementById('ayah-modal-tg-btn').onclick = () => shareText('telegram', shareStr);
    document.getElementById('ayah-modal-cp-btn').onclick = () => shareText('copy', shareStr);
    const audioBtn = document.getElementById('ayah-modal-audio-btn');
    if (audioBtn) {
      audioBtn.onclick = () => playTrack(`https://cdn.islamic.network/quran/audio/128/ar.alafasy/${globalAyahNum}.mp3`, `${surahName} (${ayahNum})`, 'Mishary Alafasy');
    }
    if (window.lucide) window.lucide.createIcons();

    try {
      const res = await fetch(`https://api.alquran.cloud/v1/ayah/${surahNum}:${ayahNum}/editions/ar.jalalayn,ar.muyassar`);
      const json = await res.json();
      if (json?.data) {
        const jEl = document.getElementById('ayah-modal-jalalayn');
        const mEl = document.getElementById('ayah-modal-muyassar');
        if (jEl && json.data[0]?.text) jEl.textContent = json.data[0].text;
        if (mEl && !initialTafsir && json.data[1]?.text) mEl.textContent = json.data[1].text;
      }
    } catch (_) {
      const jEl = document.getElementById('ayah-modal-jalalayn');
      if (jEl) jEl.textContent = initialTafsir || (state.lang === 'ar' ? 'يعمل العرض الموسع للمعاني عند توفر الاتصال بالإنترنت.' : 'Extended meanings require network connection.');
    }
  }

  function closeAyahModal() {
    const modal = document.getElementById('noor-ayah-modal');
    if (modal) modal.classList.add('hidden');
  }

  async function downloadOfflinePack() {
    const lbl = document.getElementById('offline-pack-label');
    if (lbl) lbl.textContent = state.lang === 'ar' ? 'جارٍ التنزيل محلياً...' : 'Downloading...';
    const coreSurahs = [1, 18, 36, 55, 67, 112, 113, 114];
    const cacheMap = (() => {
      try { return JSON.parse(localStorage.getItem('noor_offline_surahs') || '{}'); } catch { return {}; }
    })();
    let count = 0;
    for (const sId of coreSurahs) {
      try {
        const res = await fetch(`https://api.alquran.cloud/v1/surah/${sId}/editions/quran-uthmani,ar.muyassar`);
        const json = await res.json();
        if (json?.data?.[0]) {
          cacheMap[String(sId)] = { ok: true, uthmani: json.data[0], tafsir: json.data[1] || null };
          count++;
        }
      } catch (_) {}
    }
    try {
      const azRes = await fetch('./api/index.php?route=azkar');
      const azJson = await azRes.json();
      if (azJson?.data) localStorage.setItem('noor_offline_azkar', JSON.stringify(azJson.data));
    } catch (_) {}
    localStorage.setItem('noor_offline_surahs', JSON.stringify(cacheMap));
    localStorage.setItem('noor_offline_pack_ready', '1');
    if (lbl) lbl.textContent = state.lang === 'ar' ? `تم الحفظ (${count} سور + الأذكار) ✓` : `Saved (${count} Surahs) ✓`;
    showToast(state.lang === 'ar' ? 'تم تحميل حزمة العمل دون إنترنت على جهازك بنجاح' : 'Offline Pack saved to your device');
  }

  function toggleAutoAzkar(enabled) {
    localStorage.setItem('noor_auto_azkar_reminder', enabled ? '1' : '0');
    showToast(enabled
      ? (state.lang === 'ar' ? 'تم تفعيل تذكير أذكار الصباح والمساء تلقائياً' : 'Auto Morning/Evening Azkar enabled')
      : (state.lang === 'ar' ? 'تم إيقاف تذكير الأذكار التلقائي' : 'Auto Azkar disabled'));
  }

  function triggerAzkarReminder(period) {
    const isMorning = period === 'morning';
    const title = isMorning ? 'أذكار الصباح — منصة نور' : 'أذكار المساء — منصة نور';
    const text = isMorning
      ? 'أصبحنا وأصبح الملك لله والحمد لله لا إله إلا الله وحده لا شريك له'
      : 'أمسينا وأمسى الملك لله والحمد لله لا إله إلا الله وحده لا شريك له';
    if ('Notification' in window && Notification.permission === 'granted') {
      new Notification(title, { body: text, icon: './assets/icons/noor-logo.png' });
    }
    showToast(`${title} — جارٍ القراءة`);
    speakText(text, 'ar');
  }

  let deferredPwaPrompt = null;

  function isPwaInstalled() {
    return (window.Capacitor && window.Capacitor.isNativePlatform && window.Capacitor.isNativePlatform())
      || (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches)
      || window.navigator.standalone === true
      || localStorage.getItem('noor_pwa_installed') === '1';
  }

  function updateInstallBtnVisibility() {
    const btn = document.getElementById('install-app-btn');
    if (!btn) return;
    if (isPwaInstalled()) {
      btn.classList.add('hidden');
      btn.classList.remove('flex');
    } else {
      btn.classList.remove('hidden');
      btn.classList.add('flex');
    }
  }

  function initPwaInstall() {
    updateInstallBtnVisibility();
    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferredPwaPrompt = e;
      localStorage.removeItem('noor_pwa_installed');
      updateInstallBtnVisibility();
    });
    window.addEventListener('appinstalled', () => {
      deferredPwaPrompt = null;
      localStorage.setItem('noor_pwa_installed', '1');
      updateInstallBtnVisibility();
      showToast(state.lang === 'ar' ? 'تم تثبيت تطبيق نور على جهازك بنجاح ✓' : 'NOOR App installed successfully ✓');
    });
  }

  async function installPwa() {
    if (deferredPwaPrompt) {
      deferredPwaPrompt.prompt();
      const res = await deferredPwaPrompt.userChoice;
      deferredPwaPrompt = null;
      if (res && res.outcome === 'accepted') {
        localStorage.setItem('noor_pwa_installed', '1');
        updateInstallBtnVisibility();
      }
      return;
    }
    const hint = state.lang === 'fr'
      ? 'Menu du navigateur (⋮ ou Partager) → Ajouter à l\'écran d\'accueil / Installer'
      : (state.lang === 'en'
        ? 'Browser menu (⋮ or Share) → Add to Home screen / Install app'
        : 'للتثبيت: افتح قائمة المتصفح (⋮) أو زر المشاركة ثم اختر "تثبيت التطبيق" أو "إضافة إلى الشاشة الرئيسية"');
    showToast(hint);
  }

  function applySepiaMode() {
    const on = localStorage.getItem('noor_sepia_mode') === '1';
    ['mushaf-page-frame', 'mushaf-tafsir-col', 'quran-reader-card', 'book-page-surface'].forEach((id) => {
      const el = document.getElementById(id);
      if (el) el.classList.toggle('noor-sepia-surface', on);
    });
    document.querySelectorAll('.sepia-toggle-btn').forEach((btn) => {
      btn.classList.toggle('ring-2', on);
      btn.classList.toggle('ring-amber-600', on);
      btn.classList.toggle('bg-amber-400', on);
      btn.classList.toggle('text-emerald-950', on);
    });
  }

  function toggleSepia() {
    const next = localStorage.getItem('noor_sepia_mode') !== '1';
    localStorage.setItem('noor_sepia_mode', next ? '1' : '0');
    applySepiaMode();
    showToast(next
      ? (state.lang === 'ar' ? 'تم تفعيل وضع الورق الدافئ المريح للعين' : 'Sepia reading mode enabled')
      : (state.lang === 'ar' ? 'تم إيقاف وضع الورق الدافئ' : 'Sepia reading mode disabled'));
  }

  let pendingUpdateInfo = null;

  function compareVersions(a, b) {
    const pa = String(a || '0').split('.').map((n) => parseInt(n, 10) || 0);
    const pb = String(b || '0').split('.').map((n) => parseInt(n, 10) || 0);
    for (let i = 0; i < Math.max(pa.length, pb.length); i++) {
      const diff = (pa[i] || 0) - (pb[i] || 0);
      if (diff !== 0) return diff;
    }
    return 0;
  }

  async function fetchWithTimeout(url, options = {}, timeoutMs = 6000) {
    const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
    const timer = controller ? setTimeout(() => controller.abort(), timeoutMs) : null;
    try {
      const opts = controller ? { ...options, signal: controller.signal } : options;
      return await fetch(url, opts);
    } finally {
      if (timer) clearTimeout(timer);
    }
  }

  function normalizeReleasePayload(raw, apiBase) {
    if (!raw || typeof raw !== 'object') return null;
    if (raw.content && raw.encoding === 'base64') {
      try {
        const decoded = atob(String(raw.content).replace(/\s+/g, ''));
        raw = JSON.parse(decoded);
      } catch (_) {
        return null;
      }
    }
    if (!raw.version) return null;
    let apkUrl = raw.android_apk_url || 'https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/releases';
    if (typeof apkUrl === 'string' && apkUrl.startsWith('./')) {
      apkUrl = `${apiBase}/${apkUrl.slice(2)}`;
    }
    return {
      ok: true,
      version: String(raw.version),
      versionCode: Number(raw.versionCode || 1),
      android_apk_url: apkUrl,
      ios_url: raw.ios_url || 'https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/releases',
      notes_ar: raw.notes_ar || '',
      notes_fr: raw.notes_fr || '',
      notes_en: raw.notes_en || ''
    };
  }

  async function checkForAppUpdates(manual = false) {
    const statusEl = document.getElementById('settings-update-status');
    const dlBtn = document.getElementById('settings-download-update-btn');
    const verLbl = document.getElementById('settings-app-ver-lbl');

    if (manual && statusEl) {
      statusEl.textContent = state.lang === 'ar' ? 'جاري التحقق من التحديثات...' : 'Checking for updates...';
    }

    let currentVer = '1.0.2';
    let currentBuild = 3;
    let platform = 'android';
    if (window.NoorNative && window.NoorNative.getAppInfo) {
      const info = await window.NoorNative.getAppInfo();
      currentVer = info.version || '1.0.2';
      currentBuild = Number(info.build || 3);
      platform = window.NoorNative.platform || 'android';
    }
    if (verLbl) verLbl.textContent = `NOOR v${currentVer}`;

    try {
      const apiBase = (localStorage.getItem('noor_api_base') || 'https://noor-h.gt.tc').replace(/\/+$/, '');
      const t = Date.now();
      const candidates = [
        { url: `./api/index.php?route=app/version&t=${t}`, timeout: 4000, requireJsonCt: true },
        { url: `${apiBase}/config/app_release.json?t=${t}`, timeout: 4000, requireJsonCt: false },
        { url: `https://raw.githubusercontent.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/main/config/app_release.json?t=${t}`, timeout: 6500, requireJsonCt: false },
        { url: `https://cdn.jsdelivr.net/gh/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS@main/config/app_release.json?t=${t}`, timeout: 6500, requireJsonCt: false },
        {
          url: `https://api.github.com/repos/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/contents/config/app_release.json?ref=main`,
          timeout: 6500,
          requireJsonCt: false,
          options: { headers: { Accept: 'application/vnd.github.raw+json' } }
        }
      ];

      let json = null;
      for (const item of candidates) {
        try {
          const res = await fetchWithTimeout(item.url, { cache: 'no-store', ...(item.options || {}) }, item.timeout);
          if (!res || !res.ok) continue;
          const ct = (res.headers.get('content-type') || '').toLowerCase();
          if (item.requireJsonCt && !ct.includes('json')) continue;
          const text = await res.text();
          if (!text || text.trim().startsWith('<')) continue;
          const parsed = JSON.parse(text);
          const normalized = normalizeReleasePayload(parsed, apiBase);
          if (normalized && normalized.ok) {
            json = normalized;
            break;
          }
        } catch (_) {}
      }

      localStorage.setItem('noor_last_update_check', String(Date.now()));
      if (!json || !json.ok) throw new Error('bad_response');

      const remoteCode = Number(json.versionCode || 1);
      const remoteVer = String(json.version || '1.0.0');
      const hasUpdate = remoteCode > currentBuild || compareVersions(remoteVer, currentVer) > 0;
      const downloadUrl = platform === 'ios' ? json.ios_url : json.android_apk_url;

      pendingUpdateInfo = { ...json, downloadUrl };

      if (hasUpdate) {
        if (statusEl) {
          statusEl.textContent = state.lang === 'ar'
            ? `يتوفر تحديث جديد: v${remoteVer} (الحالي v${currentVer})`
            : `New update available: v${remoteVer} (current v${currentVer})`;
        }
        if (dlBtn) dlBtn.classList.remove('hidden');

        const modal = document.getElementById('app-update-modal');
        const mVer = document.getElementById('update-modal-version');
        const mNotes = document.getElementById('update-modal-notes');
        if (mVer) mVer.textContent = `v${remoteVer}`;
        if (mNotes) mNotes.textContent = json[`notes_${state.lang}`] || json.notes_ar || '';
        if (modal) modal.classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
      } else if (manual) {
        if (statusEl) {
          statusEl.textContent = state.lang === 'ar'
            ? `تطبيقك محدّث لآخر إصدار (v${currentVer}) ✓`
            : `Your app is up to date (v${currentVer}) ✓`;
        }
        if (dlBtn) dlBtn.classList.add('hidden');
        showToast(state.lang === 'ar' ? 'تطبيقك محدّث لآخر إصدار ✓' : 'App is up to date ✓');
      }
    } catch (_) {
      if (manual && statusEl) {
        statusEl.textContent = state.lang === 'ar'
          ? 'تعذر الاتصال بخادم التحديثات. تحقق من الإنترنت أو رابط الخادم.'
          : 'Could not reach update server. Check connection or Server URL.';
      }
    }
  }

  function openUpdateDownload() {
    const fallback = 'https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS/releases';
    const url = (pendingUpdateInfo && pendingUpdateInfo.downloadUrl) || fallback;
    if (window.NoorNative && window.NoorNative.openExternalUrl) {
      window.NoorNative.openExternalUrl(url);
    } else {
      window.open(url, '_blank', 'noopener,noreferrer');
    }
  }

  function closeUpdateModal() {
    const modal = document.getElementById('app-update-modal');
    if (modal) modal.classList.add('hidden');
  }

  document.addEventListener('DOMContentLoaded', init);

  return {
    applyTheme,
    toggleTheme,
    toggleSepia,
    applySepiaMode,
    playTrack,
    togglePlay,
    setSpeed,
    toggleRepeat,
    closeAudioPlayer,
    setCity,
    setOffsets,
    detectLocation,
    requestNotificationPermission,
    testPrayerNotification,
    showToast,
    loadSurahs,
    loadSurah,
    toggleMushafMode,
    filterSurahs,
    playCurrentSurah,
    searchCityWorldwide,
    speakText,
    startHifzLoop,
    stopHifzLoop,
    changeQuranFont,
    triggerAdhanAlert,
    closeAdhanAlert,
    replayAdhanAudio,
    enableAutoAdhan,
    saveBookmark,
    incrementZikr,
    resetZikr,
    initDatabase,
    shareText,
    inspectCurrentAyah,
    shareCurrentAyah,
    openAyahModal,
    closeAyahModal,
    downloadOfflinePack,
    toggleAutoAzkar,
    triggerAzkarReminder,
    installPwa,
    checkForAppUpdates,
    openUpdateDownload,
    closeUpdateModal
  };
})();
