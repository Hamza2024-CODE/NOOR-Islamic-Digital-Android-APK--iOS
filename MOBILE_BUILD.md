# NOOR Mobile App Build Guide (Android APK & iOS)

تم تجهيز منصة **نور (NOOR)** كمشروع تطبيق موبايل هجين متكامل عبر **Capacitor** في المجلدين `android/` و `ios/`، مع بناء حزمة ويب مستقلة داخل `mobile-www/` تعمل دون الحاجة لسيرفر PHP محلي.

## 1. أوامر التحديث والمزامنة
عند تعديل أي صفحة أو ملف تصميم أو سكربت في المشروع:
```bash
npm run cap:sync
```

## 2. استخراج ملف Android (APK)
### الطريقة الأولى: محلياً عبر Android Studio
1. افتح المشروع في Android Studio:
   ```bash
   npm run cap:android
   ```
2. من القائمة العلوية اختر: **Build → Build Bundle(s) / APK(s) → Build APK(s)**.
3. ستجد ملف `app-debug.apk` جاهزاً للتثبيت في المسار:
   `android/app/build/outputs/apk/debug/app-debug.apk`
   *(أو مباشرة عبر الطرفية إذا كان Android SDK مثبتاً: `cd android && ./gradlew assembleDebug`)*.

### الطريقة الثانية: سحابياً بدون تثبيت Android Studio (GitHub Actions)
تمت إضافة ملف [.github/workflows/build-mobile.yml](.github/workflows/build-mobile.yml)؛ بمجرد رفع المشروع إلى GitHub وتشغيل الـ Workflow من تبويب **Actions**، سيتم بناء وتحميل ملف `NOOR-Android-APK` تلقائياً.

## 3. بناء نسخة iOS (iPhone / iPad)
> يتطلب التوقيع والنشر على App Store جهاز **Mac مع Xcode** وحساب Apple Developer، بينما يجهز GitHub Actions ملف `NOOR-unsigned.ipa` سحابياً للتجربة أو التوقيع.

على جهاز Mac:
```bash
npm run cap:sync
cd ios/App && pod install
npx cap open ios
```
ثم اختر جهازك أو **Any iOS Device** واضغط **Product → Archive** للنشر على TestFlight / App Store.
