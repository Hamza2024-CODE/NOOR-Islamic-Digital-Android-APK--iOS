package com.noor.islamicplatform;

import android.content.ContentResolver;
import android.content.ContentValues;
import android.content.Intent;
import android.media.MediaScannerConnection;
import android.net.Uri;
import android.os.Build;
import android.os.Environment;
import android.provider.MediaStore;
import android.util.Base64;
import androidx.core.content.FileProvider;
import com.getcapacitor.JSObject;
import com.getcapacitor.Plugin;
import com.getcapacitor.PluginCall;
import com.getcapacitor.PluginMethod;
import com.getcapacitor.annotation.CapacitorPlugin;
import java.io.File;
import java.io.FileOutputStream;
import java.io.OutputStream;

@CapacitorPlugin(name = "NoorMedia")
public class NoorMediaPlugin extends Plugin {

    private byte[] decodeDataUrl(String raw) {
        if (raw == null) return null;
        String clean = raw.trim();
        int comma = clean.indexOf(',');
        if (comma >= 0) {
            clean = clean.substring(comma + 1);
        }
        return Base64.decode(clean, Base64.DEFAULT);
    }

    private String sanitizeFilename(String name, String fallback) {
        String out = (name == null || name.trim().isEmpty()) ? fallback : name.trim();
        out = out.replaceAll("[^a-zA-Z0-9._-]", "_");
        if (!out.toLowerCase().endsWith(".png")) {
            out = out + ".png";
        }
        return out;
    }

    @PluginMethod
    public void saveImageToGallery(PluginCall call) {
        String raw = call.getString("dataUrl");
        if (raw == null || raw.isEmpty()) {
            raw = call.getString("base64");
        }
        if (raw == null || raw.isEmpty()) {
            call.reject("Missing image data");
            return;
        }

        byte[] bytes;
        try {
            bytes = decodeDataUrl(raw);
        } catch (Exception ex) {
            call.reject("Invalid base64 image: " + ex.getMessage());
            return;
        }
        if (bytes == null || bytes.length == 0) {
            call.reject("Empty image payload");
            return;
        }

        String filename = sanitizeFilename(
            call.getString("filename"),
            "noor-dawah-" + System.currentTimeMillis() + ".png"
        );

        try {
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
                ContentResolver resolver = getContext().getContentResolver();
                ContentValues values = new ContentValues();
                values.put(MediaStore.Images.Media.DISPLAY_NAME, filename);
                values.put(MediaStore.Images.Media.MIME_TYPE, "image/png");
                values.put(MediaStore.Images.Media.RELATIVE_PATH, Environment.DIRECTORY_PICTURES + "/NOOR");
                values.put(MediaStore.Images.Media.IS_PENDING, 1);

                Uri uri = resolver.insert(MediaStore.Images.Media.EXTERNAL_CONTENT_URI, values);
                if (uri == null) {
                    call.reject("Failed to create MediaStore entry");
                    return;
                }
                try (OutputStream os = resolver.openOutputStream(uri)) {
                    if (os == null) {
                        call.reject("Failed to open output stream");
                        return;
                    }
                    os.write(bytes);
                    os.flush();
                }
                values.clear();
                values.put(MediaStore.Images.Media.IS_PENDING, 0);
                resolver.update(uri, values, null, null);

                JSObject res = new JSObject();
                res.put("ok", true);
                res.put("filename", filename);
                res.put("uri", uri.toString());
                call.resolve(res);
                return;
            }

            File picturesDir = Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_PICTURES);
            File dir = new File(picturesDir, "NOOR");
            if (!dir.exists() && !dir.mkdirs()) {
                File fallbackDir = getContext().getExternalFilesDir(Environment.DIRECTORY_PICTURES);
                dir = new File(fallbackDir, "NOOR");
                dir.mkdirs();
            }
            File outFile = new File(dir, filename);
            try (FileOutputStream fos = new FileOutputStream(outFile)) {
                fos.write(bytes);
                fos.flush();
            }
            MediaScannerConnection.scanFile(
                getContext(),
                new String[] { outFile.getAbsolutePath() },
                new String[] { "image/png" },
                null
            );

            JSObject res = new JSObject();
            res.put("ok", true);
            res.put("filename", filename);
            res.put("path", outFile.getAbsolutePath());
            call.resolve(res);
        } catch (Exception ex) {
            call.reject("Could not save image: " + ex.getMessage());
        }
    }

    @PluginMethod
    public void shareImage(PluginCall call) {
        String raw = call.getString("dataUrl");
        if (raw == null || raw.isEmpty()) {
            raw = call.getString("base64");
        }
        if (raw == null || raw.isEmpty()) {
            call.reject("Missing image data");
            return;
        }

        byte[] bytes;
        try {
            bytes = decodeDataUrl(raw);
        } catch (Exception ex) {
            call.reject("Invalid base64 image: " + ex.getMessage());
            return;
        }

        String filename = sanitizeFilename(
            call.getString("filename"),
            "noor-dawah-share.png"
        );
        String title = call.getString("title", "NOOR | بطاقة دعوية");
        String text = call.getString("text", "");

        try {
            File cacheDir = new File(getContext().getCacheDir(), "shared_cards");
            if (!cacheDir.exists()) {
                cacheDir.mkdirs();
            }
            File outFile = new File(cacheDir, filename);
            try (FileOutputStream fos = new FileOutputStream(outFile)) {
                fos.write(bytes);
                fos.flush();
            }

            Uri uri = FileProvider.getUriForFile(
                getContext(),
                getContext().getPackageName() + ".fileprovider",
                outFile
            );

            Intent shareIntent = new Intent(Intent.ACTION_SEND);
            shareIntent.setType("image/png");
            shareIntent.putExtra(Intent.EXTRA_STREAM, uri);
            if (text != null && !text.isEmpty()) {
                shareIntent.putExtra(Intent.EXTRA_TEXT, text);
            }
            shareIntent.addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION);

            Intent chooser = Intent.createChooser(shareIntent, title);
            chooser.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            getActivity().startActivity(chooser);

            JSObject res = new JSObject();
            res.put("ok", true);
            call.resolve(res);
        } catch (Exception ex) {
            call.reject("Could not share image: " + ex.getMessage());
        }
    }
}
