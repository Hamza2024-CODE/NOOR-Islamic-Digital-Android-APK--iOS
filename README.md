<div align="center">

<img src="assets/icons/noor-logo.png" alt="NOOR Islamic Digital Platform Logo" width="110" />

# NOOR | منصة نور الإسلامية الرقمية

**نورٌ يرافق يومك** — منصة إسلامية رقمية شاملة متعددة المنصات (**Web • PWA • Android APK • iOS • Smart TV**)
مصممة بتجربة عربية أصيلة وتدعم ثلاث لغات (**العربية RTL**، **الفرنسية**، **الإنجليزية**).

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Capacitor](https://img.shields.io/badge/Capacitor-7-119EFF?style=for-the-badge&logo=capacitor&logoColor=white)](https://capacitorjs.com/)
[![Android](https://img.shields.io/badge/Android-APK-3DDC84?style=for-the-badge&logo=android&logoColor=white)](android/)
[![iOS](https://img.shields.io/badge/iOS-Xcode%20%2F%20IPA-000000?style=for-the-badge&logo=apple&logoColor=white)](ios/)
[![License: MIT](https://img.shields.io/badge/License-MIT-C7A45B?style=for-the-badge)](LICENSE)

</div>

---

## نبذة عن المشروع

**منصة نور (NOOR)** هي بيئة إسلامية رقمية متكاملة تجمع بين موقع ويب ديناميكي (**PHP + MySQL**)، وتطبيق ويب تقدمي (**PWA**)، وتطبيقات هاتف أصلية (**Android APK** و **iOS**) مبنية عبر **Capacitor** للعمل بسلاسة على الهواتف الذكية والأجهزة اللوحية والحواسيب وشاشات التلفاز الذكية (`4K & Smart TV`).

---

## المميزات الرئيسية

### 1. القرآن الكريم وعلومه
* **قارئ القرآن والتفسير (`?page=quran`):** السور الـ 114 بالرسم العثماني مع التفسير الميسر وتفسير الجلالين والترجمات، ومُكرّر الحفظ (`Hifz Loop`)، وحزمة العمل دون إنترنت (**Offline Pack**).
* **المصحف الشريف التفاعلي (`?page=mushaf`):** عرض متكامل لـ 604 صفحات مع التفسير الجانبي، والتحكم في حجم الخط، و**وضع الورق الدافئ (Sepia Mode)** المريح للعين، والمشاركة الفورية للآيات.
* **أكاديمية نور (`?page=academy`):**
  * **التسميع الصوتي للحفظ بالميكروفون:** اختبار التلاوة عبر `Web Speech API` ومطابقة الكلمات بتجاهل التشكيل.
  * **مخطط الختمة اليومي:** حساب تلقائي لعدد الصفحات يومياً وبعد كل صلاة (15 / 30 / 60 / 90 يوماً).
  * **دروس التجويد، المسابقات الإسلامية، وشهادات الإنجاز القابلة للتحميل PNG، والتقويم الهجري.**

### 2. مواقيت الصلاة، القبلة، والمساجد
* **حساب فلكي دقيق (`?page=prayer`):** حساب محلي دون إنترنت (`assets/js/prayer-calc.js`) مع المزامنة عبر `AlAdhan API`، والبحث العالمي عن المدن، وبوصلة اتجاه القبلة، والتعديل اليدوي لدقائق كل صلاة.
* **نظام الأذان والتنبيهات:** تنبيه مركزي مع تشغيل الأذان وقراءة دعاء ما بعد الأذان، وإمكانية رفع صوت أذان مخصص، والتذكير التلقائي لأذكار الصباح والمساء، بالإضافة إلى **إشعارات الهاتف الأصلية في الخلفية** عبر `@capacitor/local-notifications`.
* **وضع شاشة التلفاز والمسجد (`?page=tv`):** عرض بملء الشاشة مع الساعة الرقمية، التاريخ الهجري والميلادي، العد التنازلي للإقامة، وشريط الآيات والأذكار المتجددة.
* **المجتمع والأسرة (`?page=community`):** خريطة أقرب المساجد عبر بيانات OpenStreetMap، و**ركن الطفل المسلم** (الوضوء، الأذكار، قصص الأنبياء)، و**مخطط رمضان**.

### 3. الزاد الإيماني، السيرة، والمكتبة
* **الأذكار والمسبحة الإلكترونية (`?page=azkar`):** أذكار الصباح والمساء وما بعد الصلاة والنوم والسفر مع التخريج والاستماع الصوتي والمشاركة.
* **موسوعة الحديث والفقه والنسك (`?page=tools`):** الأربعون النووية، مختارات البخاري ومسلم، رياض الصالحين، دليل العمرة والحج مع عدّادي الطواف والسعي (7 أشواط)، الرقية الشرعية الكاملة، صلاة الاستخارة، فقه العبادات، أسماء الله الحسنى (99)، حاسبة الزكاة، متتبع الصيام، ومصمم البطاقات الدعوية.
* **السيرة النبوية والمكتبة والصوتيات (`?page=seerah`, `library`, `audio`):** قارئ كتب متسلسل الصفحات مع وضع Sepia وتصدير PDF ومركز تلاوات لـ 114 سورة.

### 4. تجربة تطبيق الهاتف والإعدادات والتحديث المباشر
* **إعدادات التطبيق (`?page=settings`):** إدارة الوضع الليلي/النهاري، وضع Sepia، لغة التطبيق، حجم خط القرآن، القارئ الافتراضي، التعديل اليدوي للمواقيت، أصوات الأذان، وحزمة العمل دون إنترنت.
* **نظام التحديثات المباشرة من داخل التطبيق:** التحقق التلقائي واليدوي عبر `api/index.php?route=app/version` وملف `config/app_release.json` لتنزيل التحديثات مباشرة من الاستضافة أو GitHub Releases.
* **التحميل المباشر من الويب:** قسم مخصص في الصفحة الرئيسية لتنزيل ملف `APK` وتثبيت نسخة `iOS` مع دعم MIME Types في `.htaccess`.
* **لوحة الإدارة المستقلة (`?page=admin`):** لإدارة المحتوى والمصادر وإعدادات قاعدة البيانات.

---

## هيكلة المشروع

```text
NOOR-Islamic-Digital-Platform/
├── api/                     # واجهة JSON API (القرآن، الصلاة، الموقع، التحديثات)
├── app/                     # النواة (Database, Auth, I18n, Repository, Icons)
├── assets/                  # CSS, JS, Capacitor Bridge, Icons
├── config/                  # إعدادات البيئة وملف إصدار التطبيق (app_release.json)
├── database/                # مخطط MySQL وبيانات القرآن والأذكار والحديث
├── downloads/               # مجلد استضافة ملفات APK / IPA للتحميل المباشر
├── resources/lang/          # ملفات الترجمة (ar.php, fr.php, en.php)
├── scripts/                 # مولّد حزمة الموبايل المستقلة (build-mobile.mjs)
├── views/                   # واجهات المنصة والقوالب
├── android/                 # مشروع Android الأصلي (Capacitor)
├── ios/                     # مشروع iOS الأصلي (Capacitor + Xcode)
├── codemagic.yaml           # إعداد البناء السحابي لنظامي Android و iOS
└── .github/workflows/       # مسار GitHub Actions لبناء APK و IPA
```

---

## التشغيل المحلي للويب (XAMPP / PHP)

1. استنسخ المستودع داخل مجلد الخادم المحلي:
   ```bash
   git clone https://github.com/Hamza2024-CODE/NOOR-Islamic-Digital-Android-APK--iOS.git
   ```
2. أنشئ قاعدة بيانات باسم `noor_platform` بترميز `utf8mb4_unicode_ci` واستورد الملفين:
   * `database/schema.sql`
   * `database/seed.sql`
   *(ملاحظة: المنصة مزودة بوضع تشغيل احتياطي ذكي وتعمل واجهاتها حتى عند توقف MySQL).*
3. للتشغيل على استضافة إنتاجية، انسخ `config/live.example.php` إلى `config/live.php` وضع بيانات MySQL الخاصة بك، أو استورد `database/infinityfree_import.sql`.

---

## بناء تطبيق الهاتف (Android APK & iOS)

> راجع الدليل التفصيلي في [`MOBILE_BUILD.md`](MOBILE_BUILD.md).

### 1. توليد ومزامنة حزمة الموبايل المستقلة
```bash
npm install
npm run cap:sync
```

### 2. استخراج ملف Android (`APK`)
* افتح المشروع في **Android Studio** عبر `npm run cap:android` ثم **Build → Build Bundle(s) / APK(s) → Build APK(s)**.
* أو مباشرة عبر Gradle (مع **JDK 21**):
  ```bash
  cd android
  ./gradlew assembleDebug
  ```
* ينتج الملف في: `android/app/build/outputs/apk/debug/app-debug.apk`.

### 3. بناء نسخة iOS (`IPA`)
* **عبر جهاز Mac:**
  ```bash
  npm run cap:sync
  cd ios/App && pod install
  npx cap open ios
  ```
* **سحابياً عبر Codemagic:** استخدم ملف [`codemagic.yaml`](codemagic.yaml) الجاهز لبناء مسار `NOOR iOS App (Unsigned IPA)` على خادم `mac_mini_m2`.

---

## إطلاق تحديث جديد لمستخدمي التطبيق

1. ارفع رقم `versionCode` و `versionName` في `android/app/build.gradle` وابنِ ملف الـ `APK` الجديد.
2. ارفع ملف الـ `APK` إلى `downloads/noor-android.apk` على استضافتك.
3. حدّث الحقول (`version`, `versionCode`, `notes_ar/fr/en`) في `config/app_release.json` — سيتلقى المستخدمون إشعار التحديث والتحميل المباشر داخل التطبيق تلقائياً.

---

## التصميم والتطوير والترخيص

* **التصميم والتطوير:** **حمزة أبو بكر الصديق (Hamza Aboubakr Esseddik)**
* **الترخيص البرمجي:** مرخص بموجب رخصة [MIT License](LICENSE).
