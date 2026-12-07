/**
 * NOOR Local Astronomical Prayer Times & Qibla Bearing Calculator
 * Works 100% offline; can be verified against AlAdhan API when online.
 */
window.NoorPrayer = (function () {
  const DEG2RAD = Math.PI / 180;
  const RAD2DEG = 180 / Math.PI;

  const METHODS = {
    4: { name: 'Umm Al-Qura (Makkah)', fajr: 18.5, ishaMin: 90 },
    3: { name: 'Muslim World League (MWL)', fajr: 18, isha: 17 },
    12: { name: 'UOIF (France)', fajr: 12, isha: 12 },
    2: { name: 'ISNA (North America)', fajr: 15, isha: 15 },
    5: { name: 'Egyptian General Authority', fajr: 19.5, isha: 17.5 }
  };

  function julianDate(date) {
    let y = date.getFullYear();
    let m = date.getMonth() + 1;
    const d = date.getDate();
    if (m <= 2) { y -= 1; m += 12; }
    const A = Math.floor(y / 100);
    const B = 2 - A + Math.floor(A / 4);
    return Math.floor(365.25 * (y + 4716)) + Math.floor(30.6001 * (m + 1)) + d + B - 1524.5;
  }

  function sunPosition(jd) {
    const D = jd - 2451545.0;
    const g = (357.529 + 0.98560028 * D) % 360;
    const q = (280.459 + 0.98564736 * D) % 360;
    const L = (q + 1.915 * Math.sin(g * DEG2RAD) + 0.020 * Math.sin(2 * g * DEG2RAD)) % 360;
    const e = 23.439 - 0.00000036 * D;
    const RA = Math.atan2(Math.cos(e * DEG2RAD) * Math.sin(L * DEG2RAD), Math.cos(L * DEG2RAD)) * RAD2DEG / 15;
    const decl = Math.asin(Math.sin(e * DEG2RAD) * Math.sin(L * DEG2RAD)) * RAD2DEG;
    const eqT = q / 15 - ((RA + 24) % 24);
    return { decl, eqT: eqT > 12 ? eqT - 24 : eqT < -12 ? eqT + 24 : eqT };
  }

  function hourAngle(lat, decl, angle) {
    const cosH = (Math.sin(angle * DEG2RAD) - Math.sin(lat * DEG2RAD) * Math.sin(decl * DEG2RAD)) /
                 (Math.cos(lat * DEG2RAD) * Math.cos(decl * DEG2RAD));
    if (cosH > 1 || cosH < -1) return NaN;
    return Math.acos(cosH) * RAD2DEG / 15;
  }

  function formatHours(h) {
    if (isNaN(h)) return '--:--';
    h = (h + 24) % 24;
    const hrs = Math.floor(h);
    const mins = Math.round((h - hrs) * 60);
    const hh = mins === 60 ? (hrs + 1) % 24 : hrs;
    const mm = mins === 60 ? 0 : mins;
    return String(hh).padStart(2, '0') + ':' + String(mm).padStart(2, '0');
  }

  function calculate(lat, lng, methodId = 4, date = new Date(), offsets = {}) {
    const jd = julianDate(date);
    const { decl, eqT } = sunPosition(jd);
    const tzOffset = -date.getTimezoneOffset() / 60;
    const noon = 12 + tzOffset - lng / 15 - eqT;
    const m = METHODS[methodId] || METHODS[4];

    const sunriseH = noon - hourAngle(lat, decl, -0.833);
    const sunsetH = noon + hourAngle(lat, decl, -0.833);
    const fajrH = noon - hourAngle(lat, decl, -m.fajr);
    const asrAngle = Math.atan(1 / (1 + Math.tan(Math.abs(lat - decl) * DEG2RAD))) * RAD2DEG;
    const asrH = noon + hourAngle(lat, decl, asrAngle);
    const ishaH = m.ishaMin ? sunsetH + m.ishaMin / 60 : noon + hourAngle(lat, decl, -m.isha);

    const addMin = (h, min) => h + (Number(min) || 0) / 60;

    return {
      Fajr: formatHours(addMin(fajrH, offsets.fajr)),
      Sunrise: formatHours(sunriseH),
      Dhuhr: formatHours(addMin(noon + 2 / 60, offsets.dhuhr)),
      Asr: formatHours(addMin(asrH, offsets.asr)),
      Maghrib: formatHours(addMin(sunsetH, offsets.maghrib)),
      Isha: formatHours(addMin(ishaH, offsets.isha))
    };
  }

  function qiblaBearing(lat, lng) {
    const makkahLat = 21.422487 * DEG2RAD;
    const makkahLng = 39.826206 * DEG2RAD;
    const phi = lat * DEG2RAD;
    const lambda = lng * DEG2RAD;
    const y = Math.sin(makkahLng - lambda);
    const x = Math.cos(phi) * Math.tan(makkahLat) - Math.sin(phi) * Math.cos(makkahLng - lambda);
    return (Math.atan2(y, x) * RAD2DEG + 360) % 360;
  }

  return { calculate, qiblaBearing, METHODS };
})();
