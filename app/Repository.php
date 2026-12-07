<?php
declare(strict_types=1);

namespace Noor;

class Repository
{
    public static function getContentSources(): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            return $pdo->query('
                SELECT cs.*, cl.code AS license_code, cl.name AS license_name, cl.allows_redistribution, cl.allows_commercial
                FROM content_sources cs
                LEFT JOIN content_licenses cl ON cl.id = cs.license_id
                ORDER BY cs.category, cs.id
            ')->fetchAll();
        }
        return [
            ['id' => 1, 'name' => 'Quran Foundation (Quran.com)', 'url' => 'https://quran.com/developers', 'api_endpoint' => 'https://api.quran.com/api/v4', 'category' => 'quran', 'license_code' => 'QURAN-FOUNDATION', 'attribution_text' => 'Quran Foundation Content API v4', 'is_verified' => 1],
            ['id' => 2, 'name' => 'AlQuran Cloud / Tanzil', 'url' => 'https://tanzil.net/', 'api_endpoint' => 'https://api.alquran.cloud/v1', 'category' => 'quran', 'license_code' => 'TANZIL-TERMS', 'attribution_text' => 'Tanzil Uthmani Text Project', 'is_verified' => 1],
            ['id' => 4, 'name' => 'AlAdhan Prayer Times API', 'url' => 'https://aladhan.com/prayer-times-api', 'api_endpoint' => 'https://api.aladhan.com/v1', 'category' => 'prayer', 'license_code' => 'MIT-OPEN', 'attribution_text' => 'AlAdhan Islamic Network API', 'is_verified' => 1],
            ['id' => 5, 'name' => 'Adhan JS (Batoul Apps)', 'url' => 'https://github.com/batoulapps/adhan-js', 'api_endpoint' => null, 'category' => 'prayer', 'license_code' => 'MIT-OPEN', 'attribution_text' => 'Batoul Apps Astronomical Calculation', 'is_verified' => 1],
            ['id' => 6, 'name' => 'Sunnah.com API', 'url' => 'https://github.com/sunnah-com/api', 'api_endpoint' => 'https://api.sunnah.com/v1', 'category' => 'hadith', 'license_code' => 'QURAN-FOUNDATION', 'attribution_text' => 'Sunnah.com Hadith Collection', 'is_verified' => 1],
            ['id' => 7, 'name' => 'Hisn al-Muslim (حصن المسلم)', 'url' => 'https://hisnmuslim.com/', 'api_endpoint' => null, 'category' => 'azkar', 'license_code' => 'PUBLIC-DOMAIN', 'attribution_text' => 'Sa\'id bin Ali Al-Qahtani', 'is_verified' => 1],
            ['id' => 8, 'name' => 'OpenITI Corpus', 'url' => 'https://openiti.org/', 'api_endpoint' => 'https://openiti.org/documentation/', 'category' => 'books', 'license_code' => 'CC-BY-NC-SA-4.0', 'attribution_text' => 'Open Islamicate Texts Initiative', 'is_verified' => 1],
            ['id' => 9, 'name' => 'Al-Maktaba Al-Shamela', 'url' => 'https://shamela.ws/', 'api_endpoint' => null, 'category' => 'books', 'license_code' => 'PUBLIC-DOMAIN', 'attribution_text' => 'Shamela Digital Library Index', 'is_verified' => 1],
            ['id' => 10, 'name' => 'QuranicAudio / Islamic Network', 'url' => 'https://quranicaudio.com/', 'api_endpoint' => 'https://cdn.islamic.network/quran/audio-surah/128', 'category' => 'audio', 'license_code' => 'QURAN-FOUNDATION', 'attribution_text' => 'QuranicAudio & Islamic Network CDN', 'is_verified' => 1],
            ['id' => 11, 'name' => 'Internet Archive', 'url' => 'https://archive.org/', 'api_endpoint' => 'https://archive.org/advancedsearch.php', 'category' => 'books', 'license_code' => 'PUBLIC-DOMAIN', 'attribution_text' => 'Internet Archive Public Domain Books', 'is_verified' => 1],
        ];
    }

    public static function getReciters(): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            return $pdo->query('SELECT * FROM quran_reciters WHERE is_active = 1 ORDER BY id')->fetchAll();
        }
        return [
            ['id' => 1, 'slug' => 'mishaari_raashid_al_3afaasee', 'name_ar' => 'مشاري راشد العفاسي', 'name_fr' => 'Mishary Rashid Alafasy', 'name_en' => 'Mishary Rashid Alafasy', 'style' => 'Murattal', 'audio_base_url' => 'https://download.quranicaudio.com/quran/mishaari_raashid_al_3afaasee'],
            ['id' => 2, 'slug' => 'abdul_basit_murattal', 'name_ar' => 'عبد الباسط عبد الصمد (مرتل)', 'name_fr' => 'Abdulbasit Abdussamad', 'name_en' => 'Abdulbasit Abdussamad', 'style' => 'Murattal', 'audio_base_url' => 'https://download.quranicaudio.com/quran/abdul_basit_murattal'],
            ['id' => 3, 'slug' => 'mahmood_khaleel_al-husaree', 'name_ar' => 'محمود خليل الحصري', 'name_fr' => 'Mahmoud Khalil Al-Husary', 'name_en' => 'Mahmoud Khalil Al-Husary', 'style' => 'Murattal', 'audio_base_url' => 'https://download.quranicaudio.com/quran/mahmood_khaleel_al-husaree'],
            ['id' => 4, 'slug' => 'maher_almuaiqly', 'name_ar' => 'ماهر المعيقلي', 'name_fr' => 'Maher Al-Muaiqly', 'name_en' => 'Maher Al-Muaiqly', 'style' => 'Murattal', 'audio_base_url' => 'https://download.quranicaudio.com/quran/maher_almuaiqly'],
            ['id' => 5, 'slug' => 'sa3d_al-ghaamidi/complete', 'name_ar' => 'سعد الغامدي', 'name_fr' => 'Saad Al-Ghamdi', 'name_en' => 'Saad Al-Ghamdi', 'style' => 'Murattal', 'audio_base_url' => 'https://download.quranicaudio.com/quran/sa3d_al-ghaamidi/complete'],
            ['id' => 6, 'slug' => 'yasser_ad-dussary', 'name_ar' => 'ياسر الدوسري', 'name_fr' => 'Yasser Al-Dosari', 'name_en' => 'Yasser Al-Dosari', 'style' => 'Murattal', 'audio_base_url' => 'https://download.quranicaudio.com/quran/yasser_ad-dussary'],
        ];
    }

    public static function getAzkarCategories(): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            return $pdo->query('SELECT * FROM azkar_categories ORDER BY sort_order')->fetchAll();
        }
        return [
            ['id' => 1, 'slug' => 'morning', 'title_ar' => 'أذكار الصباح', 'title_fr' => 'Invocations du matin', 'title_en' => 'Morning Azkar', 'icon' => 'sunrise'],
            ['id' => 2, 'slug' => 'evening', 'title_ar' => 'أذكار المساء', 'title_fr' => 'Invocations du soir', 'title_en' => 'Evening Azkar', 'icon' => 'sunset'],
            ['id' => 3, 'slug' => 'after-prayer', 'title_ar' => 'أذكار بعد الصلاة', 'title_fr' => 'Après la prière', 'title_en' => 'After Prayer Azkar', 'icon' => 'sparkles'],
            ['id' => 4, 'slug' => 'sleep', 'title_ar' => 'أذكار النوم والاستيقاظ', 'title_fr' => 'Sommeil et réveil', 'title_en' => 'Sleep & Waking Up', 'icon' => 'moon'],
            ['id' => 5, 'slug' => 'quran-duas', 'title_ar' => 'أدعية من القرآن والسنة', 'title_fr' => 'Invocations du Coran et de la Sunna', 'title_en' => 'Quranic & Prophetic Duas', 'icon' => 'heart-handshake'],
            ['id' => 6, 'slug' => 'mosque-travel', 'title_ar' => 'أذكار المسجد والسفر والهم', 'title_fr' => 'Mosquée, voyage et sérénité', 'title_en' => 'Mosque, Travel & Relief', 'icon' => 'compass'],
        ];
    }

    public static function getAzkarItems(?string $categorySlug = null): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            $sql = 'SELECT ai.*, ac.slug AS category_slug, ac.title_ar AS cat_ar, ac.title_fr AS cat_fr, ac.title_en AS cat_en
                    FROM azkar_items ai
                    JOIN azkar_categories ac ON ac.id = ai.category_id
                    WHERE ai.status = "published"';
            $params = [];
            if ($categorySlug) {
                $sql .= ' AND ac.slug = ?';
                $params[] = $categorySlug;
            }
            $sql .= ' ORDER BY ac.sort_order, ai.sort_order';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        $items = [
            ['id' => 1, 'category_slug' => 'morning', 'text_ar' => 'أَصْبَحْنَا وَأَصْبَحَ الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ.', 'translation_fr' => 'Nous voici au matin et la royauté appartient à Allah. Louange à Allah, nul n\'est digne d\'adoration sauf Allah Seul sans associé.', 'translation_en' => 'We have reached the morning and all sovereignty belongs to Allah, and all praise is for Allah. None has the right to be worshipped except Allah alone.', 'reference_ar' => 'صحيح مسلم (2723) - حصن المسلم', 'reference_fr' => 'Sahih Muslim (2723)', 'reference_en' => 'Sahih Muslim (2723)', 'hadith_grade' => 'Sahih', 'repeat_count' => 1],
            ['id' => 2, 'category_slug' => 'morning', 'text_ar' => 'سُبْحَانَ اللَّهِ وَبِحَمْدِهِ.', 'translation_fr' => 'Gloire et louange à Allah.', 'translation_en' => 'Glory be to Allah and praise Him.', 'reference_ar' => 'صحيح مسلم (2692)', 'reference_fr' => 'Sahih Muslim (2692)', 'reference_en' => 'Sahih Muslim (2692)', 'hadith_grade' => 'Sahih', 'repeat_count' => 100],
            ['id' => 3, 'category_slug' => 'evening', 'text_ar' => 'أَمْسَيْنَا وَأَمْسَى الْمُلْكُ لِلَّهِ، وَالْحَمْدُ لِلَّهِ، لَا إِلَهَ إِلَّا اللَّهُ وَحْدَهُ لَا شَرِيكَ لَهُ.', 'translation_fr' => 'Nous voici au soir et la royauté appartient à Allah. Louange à Allah.', 'translation_en' => 'We have reached the evening and all sovereignty belongs to Allah.', 'reference_ar' => 'صحيح مسلم (2723)', 'reference_fr' => 'Sahih Muslim (2723)', 'reference_en' => 'Sahih Muslim (2723)', 'hadith_grade' => 'Sahih', 'repeat_count' => 1],
            ['id' => 4, 'category_slug' => 'evening', 'text_ar' => 'بِسْمِ اللَّهِ الَّذِي لَا يَضُرُّ مَعَ اسْمِهِ شَيْءٌ فِي الْأَرْضِ وَلَا فِي السَّمَاءِ وَهُوَ السَّمِيعُ الْعَلِيمُ.', 'translation_fr' => 'Au nom d\'Allah, avec le nom duquel rien sur terre ni dans les cieux ne peut nuire.', 'translation_en' => 'In the name of Allah with whose name nothing is harmed on earth nor in the heavens.', 'reference_ar' => 'أبو داود (5088) والترمذي (3388)', 'reference_fr' => 'Abu Dawud (5088)', 'reference_en' => 'Abu Dawud (5088)', 'hadith_grade' => 'Sahih', 'repeat_count' => 3],
            ['id' => 5, 'category_slug' => 'after-prayer', 'text_ar' => 'أَسْتَغْفِرُ اللَّهَ (ثلاثاً) اللَّهُمَّ أَنْتَ السَّلَامُ وَمِنْكَ السَّلَامُ، تَبَارَكْتَ يَا ذَا الْجَلَالِ وَالْإِكْرَامِ.', 'translation_fr' => 'Je demande pardon à Allah (3 fois). Ô Allah, Tu es la Paix et la paix vient de Toi.', 'translation_en' => 'I seek forgiveness from Allah (3 times). O Allah, You are Peace and from You comes peace.', 'reference_ar' => 'صحيح مسلم (591)', 'reference_fr' => 'Sahih Muslim (591)', 'reference_en' => 'Sahih Muslim (591)', 'hadith_grade' => 'Sahih', 'repeat_count' => 1],
            ['id' => 6, 'category_slug' => 'after-prayer', 'text_ar' => 'سُبْحَانَ اللَّهِ، وَالْحَمْدُ لِلَّهِ، وَاللَّهُ أَكْبَرُ.', 'translation_fr' => 'Gloire à Allah, louange à Allah, Allah est le Plus Grand.', 'translation_en' => 'Glory be to Allah, Praise be to Allah, Allah is the Greatest.', 'reference_ar' => 'صحيح مسلم (597)', 'reference_fr' => 'Sahih Muslim (597)', 'reference_en' => 'Sahih Muslim (597)', 'hadith_grade' => 'Sahih', 'repeat_count' => 33],
            ['id' => 7, 'category_slug' => 'sleep', 'text_ar' => 'بِاسْمِكَ اللَّهُمَّ أَمُوتُ وَأَحْيَا.', 'translation_fr' => 'En Ton nom, ô Allah, je meurs et je vis.', 'translation_en' => 'In Your name, O Allah, I die and I live.', 'reference_ar' => 'صحيح البخاري (6324)', 'reference_fr' => 'Sahih al-Bukhari (6324)', 'reference_en' => 'Sahih al-Bukhari (6324)', 'hadith_grade' => 'Sahih', 'repeat_count' => 1],
            ['id' => 8, 'category_slug' => 'quran-duas', 'text_ar' => 'رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً وَفِي الْآخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ.', 'translation_fr' => 'Seigneur ! Accorde-nous belle part ici-bas, et belle part dans l\'au-delà ; et protège-nous du Feu.', 'translation_en' => 'Our Lord, give us in this world good and in the Hereafter good and protect us from the Fire.', 'reference_ar' => 'سورة البقرة: 201', 'reference_fr' => 'Sourate Al-Baqara : 201', 'reference_en' => 'Surah Al-Baqarah: 201', 'hadith_grade' => 'Quran', 'repeat_count' => 1],
            ['id' => 9, 'category_slug' => 'quran-duas', 'text_ar' => 'رَبَّنَا لَا تُزِغْ قُلُوبَنَا بَعْدَ إِذْ هَدَيْتَنَا وَهَبْ لَنَا مِن لَّدُنكَ رَحْمَةً ۚ إِنَّكَ أَنتَ الْوَهَّابُ.', 'translation_fr' => 'Seigneur ! Ne laisse pas dévier nos cœurs après que Tu nous aies guidés, et accorde-nous Ta miséricorde.', 'translation_en' => 'Our Lord, let not our hearts deviate after You have guided us and grant us from Yourself mercy.', 'reference_ar' => 'سورة آل عمران: 8', 'reference_fr' => 'Sourate Al-Imran : 8', 'reference_en' => 'Surah Ali-Imran: 8', 'hadith_grade' => 'Quran', 'repeat_count' => 1],
            ['id' => 10, 'category_slug' => 'mosque-travel', 'text_ar' => 'اللَّهُمَّ افْتَحْ لِي أَبْوَابَ رَحْمَتِكَ.', 'translation_fr' => 'Ô Allah, ouvre-moi les portes de Ta miséricorde (en entrant à la mosquée).', 'translation_en' => 'O Allah, open the gates of Your mercy for me (entering the mosque).', 'reference_ar' => 'صحيح مسلم (713)', 'reference_fr' => 'Sahih Muslim (713)', 'reference_en' => 'Sahih Muslim (713)', 'hadith_grade' => 'Sahih', 'repeat_count' => 1],
            ['id' => 11, 'category_slug' => 'mosque-travel', 'text_ar' => 'سُبْحَانَ الَّذِي سَخَّرَ لَنَا هَذَا وَمَا كُنَّا لَهُ مُقْرِنِينَ وَإِنَّا إِلَى رَبِّنَا لَمُنقَلِبُونَ.', 'translation_fr' => 'Gloire à Celui qui a mis ceci à notre service alors que nous n\'étions pas capables de les dominer.', 'translation_en' => 'Glory to Him who has subjected this to us, and we could never have it [by our efforts].', 'reference_ar' => 'سورة الزخرف: 13-14 - دعاء السفر', 'reference_fr' => 'Sourate Az-Zukhruf : 13-14', 'reference_en' => 'Surah Az-Zukhruf: 13-14', 'hadith_grade' => 'Quran / Muslim', 'repeat_count' => 1],
            ['id' => 12, 'category_slug' => 'mosque-travel', 'text_ar' => 'لَا إِلَهَ إِلَّا أَنتَ سُبْحَانَكَ إِنِّي كُنتُ مِنَ الظَّالِمِينَ.', 'translation_fr' => 'Point de divinité à part Toi ! Pureté à Toi ! J\'ai été vraiment du nombre des injustes.', 'translation_en' => 'There is no deity except You; exalted are You. Indeed, I have been of the wrongdoers.', 'reference_ar' => 'سورة الأنبياء: 87 - دعاء الكرب', 'reference_fr' => 'Sourate Al-Anbiya : 87', 'reference_en' => 'Surah Al-Anbiya: 87', 'hadith_grade' => 'Quran / Sahih', 'repeat_count' => 3],
        ];
        $impFile = __DIR__ . '/../storage/imported_azkar.json';
        if (file_exists($impFile)) {
            $imp = json_decode(file_get_contents($impFile) ?: '[]', true) ?: [];
            foreach ($imp as $row) {
                if (($row['status'] ?? 'published') === 'published') {
                    $items[] = $row;
                }
            }
        }
        if ($categorySlug) {
            return array_values(array_filter($items, fn($i) => $i['category_slug'] === $categorySlug));
        }
        return $items;
    }

    public static function getSeerahSections(): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            return $pdo->query('SELECT * FROM seerah_sections WHERE status = "published" ORDER BY sort_order')->fetchAll();
        }
        return [
            [
                'id' => 1, 'slug' => 'birth-and-childhood', 'period_years' => '570 - 595 CE',
                'title_ar' => 'المولد الشريف والنشأة المباركة', 'title_fr' => 'Naissance et jeunesse du Prophète ﷺ', 'title_en' => 'Birth & Early Life of the Prophet ﷺ',
                'summary_ar' => 'وُلد النبي محمد ﷺ في مكة المكرمة عام الفيل، ونشأ يتيماً وعُرف بالصادق الأمين.',
                'summary_fr' => 'Né à La Mecque durant l\'année de l\'Éléphant, il fut connu pour sa véracité et sa loyauté.',
                'summary_en' => 'Born in Makkah in the Year of the Elephant, renowned as As-Sadiq Al-Amin.',
                'content_ar' => 'وُلد رسول الله محمد بن عبد الله ﷺ في مكة المكرمة يوم الاثنين في شهر ربيع الأول عام الفيل (نحو 570م). توفي والده عبد الله قبل ولادته، ثم أُرسل إلى بادية بني سعد عند حليمة السعدية. وبعد وفاة أمه آمنة، كفله جده عبد المطلب ثم عمه أبو طالب. اشتهر بأمانته وحكمته قبل البعثة.',
                'content_fr' => 'Le Messager d\'Allah ﷺ naquit à La Mecque vers 570. Confié à Halima as-Sa\'diyya, puis élevé par son grand-père Abd al-Muttalib et son oncle Abu Talib, sa probité lui valut le titre d\'Al-Amin.',
                'content_en' => 'Prophet Muhammad ﷺ was born in Makkah around 570 CE. Raised in the desert with Halimah al-Sa\'diyah and cared for by Abdul-Muttalib and Abu Talib, he earned the title Al-Amin for his integrity.',
                'lessons_ar' => 'الأمانة والصدق أساس الدعوة قبل نزول الوحي.', 'lessons_fr' => 'L\'intégrité précède le message prophétique.', 'lessons_en' => 'Integrity and trustworthiness lay the foundation for leadership.',
                'references_text' => 'الرحيق المختوم؛ السيرة النبوية لابن هشام؛ صحيح البخاري.',
            ],
            [
                'id' => 2, 'slug' => 'revelation-makkah', 'period_years' => '610 - 622 CE',
                'title_ar' => 'بدء الوحي والعهد المكي', 'title_fr' => 'Début de la Révélation et période mecquoise', 'title_en' => 'Beginning of Revelation & Meccan Period',
                'summary_ar' => 'نزل الوحي في غار حراء وامتد العهد المكي ثلاث عشرة سنة في بناء العقيدة والصبر.',
                'summary_fr' => 'La révélation débuta dans la grotte de Hira, ouvrant treize années d\'éducation spirituelle.',
                'summary_en' => 'Revelation began in the Cave of Hira, opening thirteen years of spiritual grounding.',
                'content_ar' => 'لما بلغ النبي ﷺ الأربعين، نزل عليه جبريل عليه السلام في غار حراء بأولى آيات سورة العلق. بدأت الدعوة سراً ثم جهراً، وصبر المسلمون على أذى قريش، وشهدت المرحلة رحلة الإسراء والمعراج وفرض الصلوات الخمس.',
                'content_fr' => 'À quarante ans, dans la grotte de Hira, l\'ange Jibril transmit les premiers versets du Coran. Pendant treize ans, le Prophète ﷺ appela au monothéisme pur et les cinq prières furent prescrites.',
                'content_en' => 'At age forty in the Cave of Hira, Angel Jibril brought the first verses of Surah Al-Alaq. For thirteen years in Makkah, the Prophet ﷺ called to pure monotheism and the five daily prayers were prescribed.',
                'lessons_ar' => 'ترسيخ التوحيد والثبات على المبدأ رغم الشدائد.', 'lessons_fr' => 'L\'ancrage spirituel et la patience face aux épreuves.', 'lessons_en' => 'Spiritual resilience and conviction precede societal transformation.',
                'references_text' => 'صحيح البخاري (كتاب بدء الوحي)؛ الرحيق المختوم.',
            ],
            [
                'id' => 3, 'slug' => 'hijrah-madinah', 'period_years' => '622 - 630 CE',
                'title_ar' => 'الهجرة وبناء المجتمع المدني', 'title_fr' => 'L\'Hégire et l\'édification de Médine', 'title_en' => 'The Hijrah & Madinan Community',
                'summary_ar' => 'هاجر النبي ﷺ إلى المدينة المنورة وبنى المسجد النبوي وآخى بين المهاجرين والأنصار.',
                'summary_fr' => 'L\'Hégire vers Médine marqua la fondation d\'une société juste et la Charte de Médine.',
                'summary_en' => 'The Hijrah to Madinah established the Prophet\'s Mosque, brotherhood, and civic justice.',
                'content_ar' => 'أذن الله لرسوله ﷺ بالهجرة إلى المدينة بصحبة أبي بكر الصديق. بنى المسجد النبوي، وآخى بين المهاجرين والأنصار، ووضع وثيقة المدينة لتنظيم العدل والتعايش.',
                'content_fr' => 'En 622, le Prophète ﷺ accomplit l\'Hégire avec Abu Bakr, édifia la Mosquée et rédigea la Constitution de Médine.',
                'content_en' => 'In 622 CE, the Prophet ﷺ migrated with Abu Bakr, built Al-Masjid an-Nabawi, and drafted the Constitution of Madinah.',
                'lessons_ar' => 'التخطيط والتوكل، وبناء المجتمع على الأخوة والعدل.', 'lessons_fr' => 'Planification, confiance en Allah et justice sociale.', 'lessons_en' => 'Combining careful planning with trust in Allah and justice.',
                'references_text' => 'صحيح البخاري؛ السيرة النبوية لابن هشام.',
            ],
            [
                'id' => 4, 'slug' => 'badr-battle', 'period_years' => '2 AH (624 CE)',
                'title_ar' => 'غزوة بدر الكبرى (يوم الفرقان)', 'title_fr' => 'La Bataille de Badr', 'title_en' => 'The Battle of Badr',
                'summary_ar' => 'أول معركة فاصلة في الإسلام، انتصر فيها 313 صحابياً بإمداد الله وملائكته.',
                'summary_fr' => 'Première bataille décisive où 313 compagnons remportèrent la victoire avec le secours d\'Allah.',
                'summary_en' => 'First decisive battle where 313 companions triumphed by Allah\'s help.',
                'content_ar' => 'وقعت غزوة بدر في السابع عشر من رمضان في السنة الثانية للهجرة. خرج المسلمون في نحو ثلاثمائة وبضعة عشر رجلاً، وواجهوا جيش قريش البالغ نحو ألف مقاتل. استشار النبي ﷺ أصحابه وتضرع إلى الله بالدعاء، فأنزل الله الملائكة مدداً للمؤمنين، وانتصر المسلمون نصراً مؤزراً أعز الله به الإسلام.',
                'content_fr' => 'Le 17 Ramadan de l\'an 2 de l\'Hégire, 313 musulmans affrontèrent une armée mecquoise de 1000 hommes. Après la consultation et l\'invocation fervente du Prophète ﷺ, Allah accorda une victoire éclatante.',
                'content_en' => 'On 17 Ramadan 2 AH, 313 Muslims faced a Quraysh army of 1,000. Following shura and the Prophet\'s earnest supplication, Allah sent angelic support and granted a decisive victory.',
                'lessons_ar' => 'النصر من عند الله مع الأخذ بالأسباب والشورى والدعاء.', 'lessons_fr' => 'La victoire vient d\'Allah avec la consultation et l\'invocation.', 'lessons_en' => 'Victory comes from Allah alongside preparation, consultation, and dua.',
                'references_text' => 'القرآن الكريم (سورة الأنفال)؛ صحيح البخاري؛ الرحيق المختوم.',
            ],
            [
                'id' => 5, 'slug' => 'uhud-battle', 'period_years' => '3 AH (625 CE)',
                'title_ar' => 'غزوة أحد ودروس الطاعة والثبات', 'title_fr' => 'La Bataille d\'Uhud', 'title_en' => 'The Battle of Uhud',
                'summary_ar' => 'ابتلاء عظيم للمسلمين قرب جبل أحد، أظهر أهمية الالتزام بأمر القائد والثبات عند الشدة.',
                'summary_fr' => 'Une grande épreuve près du mont Uhud enseignant l\'obéissance et la constance.',
                'summary_en' => 'A profound test near Mount Uhud highlighting discipline and steadfastness.',
                'content_ar' => 'في شوال من السنة الثالثة للهجرة زحفت قريش بثلاثة آلاف مقاتل إلى المدينة. وضع النبي ﷺ خمسين رامياً على جبل الرماة لحماية ظهر الجيش. في البداية انتصر المسلمون، لكن نزول معظم الرماة أدى إلى التفاف خالد بن الوليد واستشهاد سبعين صحابياً منهم حمزة بن عبد المطلب رضي الله عنه.',
                'content_fr' => 'En l\'an 3 de l\'Hégire, Quraysh marcha avec 3000 hommes. Après un début favorable, le départ des archers de la colline provoqua un revers et le martyre de Hamza ibn Abd al-Muttalib.',
                'content_en' => 'In 3 AH, Quraysh marched with 3,000 fighters. Initial success turned into a severe test when archers left their post, resulting in the martyrdom of 70 companions including Hamza.',
                'lessons_ar' => 'خطورة مخالفة أمر القائد، وأن الابتلاء يمحص الصفوف.', 'lessons_fr' => 'L\'importance de la discipline et la patience dans l\'épreuve.', 'lessons_en' => 'Discipline and obedience to leadership are vital in adversity.',
                'references_text' => 'سورة آل عمران (121-179)؛ صحيح البخاري؛ السيرة النبوية لابن هشام.',
            ],
            [
                'id' => 6, 'slug' => 'ahzab-trench', 'period_years' => '5 AH (627 CE)',
                'title_ar' => 'غزوة الأحزاب (الخندق) وصلح الحديبية', 'title_fr' => 'La Bataille du Fossé et Hudaybiyyah', 'title_en' => 'Battle of the Trench & Hudaybiyyah',
                'summary_ar' => 'حفر المسلمون الخندق بمشورة سلمان الفارسي، ثم تلا ذلك صلح الحديبية الذي سماه الله فتحاً مبيناً.',
                'summary_fr' => 'La défense de Médine par le fossé de Salman al-Farisi, suivie du pacte de Hudaybiyyah.',
                'summary_en' => 'Defending Madinah with the trench advised by Salman al-Farisi, followed by Hudaybiyyah.',
                'content_ar' => 'اجتمعت الأحزاب في عشرة آلاف مقاتل لحصار المدينة، فأشار سلمان الفارسي بحفر الخندق. صمد المسلمون شهراً حتى أرسل الله ريحاً فرّقت شمل الأحزاب. وفي السنة السادسة أُبرم صلح الحديبية الذي فتح أبواب الدعوة السلمية ودخل الناس في دين الله أفواجاً.',
                'content_fr' => 'Assiégée par 10 000 coalisés, Médine fut protégée par le fossé conseillé par Salman al-Farisi. L\'an 6 vit le traité de Hudaybiyyah ouvrir une ère de paix et de diffusion du message.',
                'content_en' => 'Besieged by 10,000 confederates, Madinah was defended by the trench proposed by Salman al-Farisi. In 6 AH, the Treaty of Hudaybiyyah paved the way for peaceful expansion.',
                'lessons_ar' => 'الاستفادة من الخبرات والتخطيط الاستراتيجي، وقيمة السلام في نشر الدعوة.', 'lessons_fr' => 'La stratégie collective et la valeur de la paix.', 'lessons_en' => 'Strategic innovation and the power of peaceful diplomacy.',
                'references_text' => 'سورة الأحزاب؛ سورة الفتح؛ صحيح البخاري.',
            ],
            [
                'id' => 7, 'slug' => 'khaybar-hunayn-tabuk', 'period_years' => '7 - 9 AH',
                'title_ar' => 'غزوة خيبر وحنين وتبوك', 'title_fr' => 'Expéditions de Khaybar, Hunayn et Tabouk', 'title_en' => 'Khaybar, Hunayn & Tabuk',
                'summary_ar' => 'محطات كبرى في الدفاع عن دولة الإسلام، أبرزها فتح خيبر على يد علي رضي الله عنه وثبات حنين ومسيرة تبوك.',
                'summary_fr' => 'Étapes majeures de la consolidation de l\'État musulman à Khaybar, Hunayn et Tabouk.',
                'summary_en' => 'Major milestones in securing the Muslim community at Khaybar, Hunayn, and Tabuk.',
                'content_ar' => 'في السنة السابعة فتح المسلمون حصون خيبر. وبعد فتح مكة في السنة الثامنة وقعت غزوة حنين التي علّمت المسلمين أن النصر بالتوكل على الله لا بالكثرة. وفي السنة التاسعة قاد النبي ﷺ جيش العسرة إلى تبوك في حرٍ شديد لحماية حدود الجزيرة العربية.',
                'content_fr' => 'En l\'an 7, Khaybar fut ouverte. En l\'an 8, Hunayn rappela que la victoire vient d\'Allah seul, et en l\'an 9 l\'expédition de Tabouk sécurisa les frontières du nord.',
                'content_en' => 'In 7 AH Khaybar was opened. In 8 AH Hunayn taught reliance on Allah over numbers, and in 9 AH the Tabuk expedition secured the northern frontier.',
                'lessons_ar' => 'لا غرور بالكثرة، والتضحية بالمال والنفس في سبيل الحق.', 'lessons_fr' => 'Humilité face au nombre et sacrifice pour la vérité.', 'lessons_en' => 'Reliance on Allah over numbers, and dedication in hardship.',
                'references_text' => 'سورة التوبة؛ صحيح البخاري ومسلم؛ الرحيق المختوم.',
            ],
            [
                'id' => 8, 'slug' => 'conquest-farewell', 'period_years' => '8 - 11 AH (630 - 632 CE)',
                'title_ar' => 'فتح مكة وحجة الوداع ووفاة النبي ﷺ', 'title_fr' => 'Conquête de La Mecque et Pèlerinage d\'Adieu', 'title_en' => 'Conquest of Makkah & Farewell Pilgrimage',
                'summary_ar' => 'دخل مكة فاتحاً بالعفو العام وألقى خطبة حجة الوداع الجامعة لحقوق الإنسان، ثم التحق بالرفيق الأعلى.',
                'summary_fr' => 'Entré à La Mecque avec pardon général, il prononça le sermon du Pèlerinage d\'Adieu.',
                'summary_en' => 'Entering Makkah with amnesty, he delivered the Farewell Sermon on human dignity.',
                'content_ar' => 'في رمضان من السنة الثامنة للهجرة فتح المسلمون مكة وعفا النبي ﷺ عن أهلها: (اذهبوا فأنتم الطلقاء). وفي السنة العاشرة حج ﷺ حجة الوداع وألقى خطبته التاريخية مؤكداً المساواة وحرمة الدماء والأموال، وفي ربيع الأول سنة 11 هـ التحق ﷺ بالرفيق الأعلى تاركاً الأمة على المحجة البيضاء.',
                'content_fr' => 'En l\'an 8 de l\'Hégire, La Mecque fut ouverte pacifiquement. En l\'an 10, il rappela la dignité humaine et l\'égalité, puis rejoignit le Compagnon Suprême en l\'an 11.',
                'content_en' => 'In 8 AH Makkah opened peacefully with general amnesty. In 10 AH he delivered the Farewell Sermon affirming human equality, before passing away in 11 AH.',
                'lessons_ar' => 'الرحمة والعفو عند المقدرة وشمولية قيم الإسلام في العدل والمساواة.', 'lessons_fr' => 'Clémence dans la victoire et valeurs universelles.', 'lessons_en' => 'Mercy in victory and universal human dignity.',
                'references_text' => 'صحيح مسلم (كتاب الحج)؛ الرحيق المختوم؛ البداية والنهاية.',
            ],
        ];
    }

    public static function getLibraryBooks(?string $catSlug = null, ?string $search = null): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            $sql = 'SELECT lb.*, lc.slug AS category_slug, lc.name_ar AS cat_ar, lc.name_fr AS cat_fr, lc.name_en AS cat_en,
                           cs.name AS source_name, cl.code AS license_code
                    FROM library_books lb
                    JOIN library_categories lc ON lc.id = lb.category_id
                    LEFT JOIN content_sources cs ON cs.id = lb.source_id
                    LEFT JOIN content_licenses cl ON cl.id = lb.license_id
                    WHERE lb.status = "published"';
            $params = [];
            $impBooks = __DIR__ . '/../storage/imported_books.json';
        if (file_exists($impBooks)) {
            $imp = json_decode(file_get_contents($impBooks) ?: '[]', true) ?: [];
            foreach ($imp as $row) {
                if (($row['status'] ?? 'published') === 'published') {
                    $books[] = $row;
                }
            }
        }
        if ($catSlug) {
                $sql .= ' AND lc.slug = ?';
                $params[] = $catSlug;
            }
            if ($search) {
                $sql .= ' AND (lb.title_ar LIKE ? OR lb.title_fr LIKE ? OR lb.title_en LIKE ? OR lb.author_ar LIKE ?)';
                $like = '%' . $search . '%';
                array_push($params, $like, $like, $like, $like);
            }
            $sql .= ' ORDER BY lb.id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        $books = [
            [
                'id' => 1, 'category_slug' => 'seerah', 'cat_ar' => 'السيرة النبوية', 'cat_fr' => 'Sîra', 'cat_en' => 'Seerah',
                'title_ar' => 'الرحيق المختوم', 'title_fr' => 'Le Nectar Cacheté', 'title_en' => 'The Sealed Nectar',
                'author_ar' => 'صفي الرحمن المباركفوري', 'author_fr' => 'Safi-ur-Rahman Al-Mubarakpuri', 'author_en' => 'Safi-ur-Rahman Al-Mubarakpuri',
                'description_ar' => 'من أشهر كتب السيرة النبوية المعاصرة الموثقة بالأسانيد والروايات الصحيحة.',
                'description_fr' => 'Ouvrage de référence sur la biographie du Prophète ﷺ.',
                'description_en' => 'Award-winning biography of Prophet Muhammad ﷺ.',
                'sample_text_ar' => 'الحمد لله الذي أرسل رسوله بالهدى ودين الحق ليظهره على الدين كله...',
                'sample_text_fr' => 'Cet ouvrage retrace la vie du Prophète ﷺ selon les sources les plus fiables.',
                'sample_text_en' => 'This book chronicles the Prophetic Seerah based on authentic sources.',
                'pages_ar' => [
                    "الصفحة 1 — مقدمة في مكانة السيرة النبوية:\nالحمد لله الذي أرسل رسوله بالهدى ودين الحق ليظهره على الدين كله، وكفى بالله شهيداً. دراسة السيرة النبوية ليست مجرد سرد لأحداث تاريخية، بل هي فهم عملي لتطبيق القرآن الكريم في حياة الفرد والمجتمع.",
                    "الصفحة 2 — العرب قبل البعثة:\nكان العالم قبل بعثة النبي ﷺ يعيش في ظلمات الجهل والظلم، وكانت الجزيرة العربية موطناً لقبائل متفرقة، غير أن بيت الله الحرام في مكة ظل مركزاً روحياً، حتى أذن الله بشروق شمس الرسالة الخاتمة.",
                    "الصفحة 3 — المولد والنشأة:\nوُلد محمد بن عبد الله ﷺ في مكة في ربيع الأول عام الفيل، ونشأ يتيماً كريماً، وعُرف بين قومه بالصادق الأمين، فحفظه الله من مساوئ الجاهلية وهيّأه لحمل الأمانة العظمى.",
                    "الصفحة 4 — البعثة والهجرة والفتح:\nنزل الوحي في غار حراء، ثم هاجر ﷺ إلى المدينة وأقام دولة العدل والأخوة، وخاض غزوات الدفاع الكبرى كبدر والأحزاب، حتى فتح الله عليه مكة ودخل الناس في دين الله أفواجاً."
                ],
                'source_url' => 'https://shamela.ws/book/12816', 'source_name' => 'Al-Maktaba Al-Shamela', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 2, 'category_slug' => 'hadith', 'cat_ar' => 'الحديث الشريف', 'cat_fr' => 'Hadith', 'cat_en' => 'Hadith',
                'title_ar' => 'رياض الصالحين', 'title_fr' => 'Les Jardins des Vertueux', 'title_en' => 'Gardens of the Righteous',
                'author_ar' => 'الإمام النووي', 'author_fr' => 'Imam An-Nawawi', 'author_en' => 'Imam An-Nawawi',
                'description_ar' => 'مجموعة منتقاة من الأحاديث الصحيحة في الأخلاق والآداب والعبادات.',
                'description_fr' => 'Recueil classique de hadiths authentiques.',
                'description_en' => 'Classical compilation of authentic hadiths on character and worship.',
                'sample_text_ar' => 'باب الإخلاص: إنما الأعمال بالنيات، وإنما لكل امرئ ما نوى.',
                'sample_text_fr' => 'Chapitre de la sincérité : Les actes ne valent que par leurs intentions.',
                'sample_text_en' => 'Chapter on Sincerity: Actions are judged by intentions.',
                'pages_ar' => [
                    "الصفحة 1 — باب الإخلاص وإحضار النية:\nعن أمير المؤمنين أبي حفص عمر بن الخطاب رضي الله عنه قال: سمعت رسول الله ﷺ يقول: «إنما الأعمال بالنيات، وإنما لكل امرئ ما نوى، فمن كانت هجرته إلى الله ورسوله فهجرته إلى الله ورسوله» (متفق عليه).",
                    "الصفحة 2 — باب التوبة:\nقال الله تعالى: ﴿وَتُوبُوا إِلَى اللَّهِ جَمِيعًا أَيُّهَ الْمُؤْمِنُونَ لَعَلَّكُمْ تُفْلِحُونَ﴾. وعن أبي هريرة رضي الله عنه قال: سمعت رسول الله ﷺ يقول: «والله إني لأستغفر الله وأتوب إليه في اليوم أكثر من سبعين مرة» (رواه البخاري).",
                    "الصفحة 3 — باب الصبر:\nعن أبي يحيى صهيب بن سنان رضي الله عنه قال: قال رسول الله ﷺ: «عجباً لأمر المؤمن إن أمره كله له خير، وليس ذلك لأحد إلا للمؤمن؛ إن أصابته سراء شكر فكان خيراً له، وإن أصابته ضراء صبر فكان خيراً له» (رواه مسلم)."
                ],
                'source_url' => 'https://sunnah.com/riyadussalihin', 'source_name' => 'Sunnah.com', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 3, 'category_slug' => 'hadith', 'cat_ar' => 'الحديث الشريف', 'cat_fr' => 'Hadith', 'cat_en' => 'Hadith',
                'title_ar' => 'الأربعون النووية', 'title_fr' => 'Les Quarante Hadiths', 'title_en' => 'Forty Hadith Nawawi',
                'author_ar' => 'الإمام النووي', 'author_fr' => 'Imam An-Nawawi', 'author_en' => 'Imam An-Nawawi',
                'description_ar' => 'أربعون حديثاً جامعاً لأصول الدين وقواعد الإسلام.',
                'description_fr' => 'Quarante-deux hadiths fondamentaux de l\'Islam.',
                'description_en' => 'Forty-two foundational hadiths of Islam.',
                'sample_text_ar' => 'الحديث الأول: إنما الأعمال بالنيات. الحديث الثاني: حديث جبريل.',
                'sample_text_fr' => 'Hadith 1 : Les intentions. Hadith 2 : L\'Islam, l\'Iman et l\'Ihsan.',
                'sample_text_en' => 'Hadith 1: Intentions. Hadith 2: Islam, Iman, and Ihsan.',
                'pages_ar' => [
                    "الصفحة 1 — الحديث الأول (النية):\nعن عمر بن الخطاب رضي الله عنه قال: سمعت رسول الله ﷺ يقول: «إنما الأعمال بالنيات وإنما لكل امرئ ما نوى...»",
                    "الصفحة 2 — الحديث الثاني (مراتب الدين):\nحديث جبريل عليه السلام في بيان الإسلام والإيمان والإحسان: «الإحسان أن تعبد الله كأنك تراه، فإن لم تكن تراه فإنه يراك» (رواه مسلم).",
                    "الصفحة 3 — الحديث الثالث (أركان الإسلام):\nعن ابن عمر رضي الله عنهما قال: سمعت رسول الله ﷺ يقول: «بني الإسلام على خمس: شهادة أن لا إله إلا الله وأن محمداً رسول الله، وإقام الصلاة، وإيتاء الزكاة، وحج البيت، وصوم رمضان»."
                ],
                'source_url' => 'https://sunnah.com/nawawi40', 'source_name' => 'Sunnah.com', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 4, 'category_slug' => 'azkar', 'cat_ar' => 'الأذكار والأدعية', 'cat_fr' => 'Invocations', 'cat_en' => 'Azkar & Duas',
                'title_ar' => 'حصن المسلم', 'title_fr' => 'La Citadelle du Musulman', 'title_en' => 'Fortress of the Muslim',
                'author_ar' => 'سعيد بن علي القحطاني', 'author_fr' => 'Sa\'id Al-Qahtani', 'author_en' => 'Sa\'id Al-Qahtani',
                'description_ar' => 'كتاب جامع للأذكار والأدعية اليومية المأثورة عن النبي ﷺ مع التخريج.',
                'description_fr' => 'Recueil des invocations authentiques du quotidien.',
                'description_en' => 'Essential compilation of authentic daily supplications.',
                'sample_text_ar' => 'كتاب الذكر والدعاء من الكتاب والسنة.',
                'sample_text_fr' => 'Ce recueil rassemble les invocations authentiques.',
                'sample_text_en' => 'This book gathers authentic remembrances from the Quran and Sunnah.',
                'pages_ar' => [
                    "الصفحة 1 — فضل الذكر:\nقال الله تعالى: ﴿فَاذْكُرُونِي أَذْكُرْكُمْ وَاشْكُرُوا لِي وَلَا تَكْفُرُونِ﴾. وقال النبي ﷺ: «مثل الذي يذكر ربه والذي لا يذكر ربه مثل الحي والميت» (رواه البخاري).",
                    "الصفحة 2 — أذكار الاستيقاظ والصباح:\n«الحمد لله الذي أحيانا بعد ما أماتنا وإليه النشور». «أصبحنا وأصبح الملك لله، والحمد لله، لا إله إلا الله وحده لا شريك له».",
                    "الصفحة 3 — أذكار المساء والنوم:\n«باسمك ربي وضعت جنبي وبك أرفعه، إن أمسكت نفسي فارحمها، وإن أرسلتها فاحفظها بما تحفظ به عبادك الصالحين»."
                ],
                'source_url' => 'https://hisnmuslim.com/', 'source_name' => 'Hisn al-Muslim', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 5, 'category_slug' => 'tafsir', 'cat_ar' => 'التفسير', 'cat_fr' => 'Tafsir', 'cat_en' => 'Tafsir',
                'title_ar' => 'تفسير السعدي (تيسير الكريم الرحمن)', 'title_fr' => 'Tafsir As-Sa\'di', 'title_en' => 'Tafsir As-Sa\'di',
                'author_ar' => 'الشيخ عبد الرحمن السعدي', 'author_fr' => 'Cheikh As-Sa\'di', 'author_en' => 'Shaykh As-Sa\'di',
                'description_ar' => 'تفسير ميسر وواضح المعاني يجمع بين سلاسة العبارة وعمق الفوائد.',
                'description_fr' => 'Exégèse claire et accessible du Saint Coran.',
                'description_en' => 'Clear and accessible Quran exegesis.',
                'sample_text_ar' => 'تفسير سورة الفاتحة وآية الكرسي.',
                'sample_text_fr' => 'Exégèse de Sourate Al-Fatiha.',
                'sample_text_en' => 'Exegesis of Surah Al-Fatihah.',
                'pages_ar' => [
                    "الصفحة 1 — تفسير سورة الفاتحة:\n﴿الْحَمْدُ لِلَّهِ رَبِّ الْعَالَمِينَ﴾: الحمد هو الثناء على الله بصفاته التي كلها أوصاف كمال، وبنعمه الظاهرة والباطنة، الدينية والدنيوية.",
                    "الصفحة 2 — تفسير ﴿إِيَّاكَ نَعْبُدُ وَإِيَّاكَ نَسْتَعِينُ﴾:\nأي نخصك وحدك بالعبادة والاستعانة، وتقديم المعمول يفيد الحصر، والعبادة اسم جامع لكل ما يحبه الله ويرضاه من الأعمال الظاهرة والباطنة.",
                    "الصفحة 3 — تفسير آية الكرسي (البقرة: 255):\n﴿اللَّهُ لَا إِلَٰهَ إِلَّا هُوَ الْحَيُّ الْقَيُّومُ﴾: هذه أعظم آية في كتاب الله، لاشتمالها على توحيد الألوهية والربوبية والأسماء والصفات، وكمال حياة الله وقيوميته على خلقه."
                ],
                'source_url' => 'https://shamela.ws/book/22668', 'source_name' => 'Al-Maktaba Al-Shamela', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 6, 'category_slug' => 'history', 'cat_ar' => 'التاريخ والتراجم', 'cat_fr' => 'Histoire islamique', 'cat_en' => 'Islamic History',
                'title_ar' => 'البداية والنهاية', 'title_fr' => 'Al-Bidayah wa\'n-Nihayah', 'title_en' => 'Al-Bidayah wa\'n-Nihayah',
                'author_ar' => 'الحافظ ابن كثير', 'author_fr' => 'Ibn Kathir', 'author_en' => 'Ibn Kathir',
                'description_ar' => 'موسوعة تاريخية إسلامية كبرى مفهرسة في مدونة OpenITI المفتوحة.',
                'description_fr' => 'Grande encyclopédie historique disponible dans OpenITI.',
                'description_en' => 'Monumental historical chronicle indexed in OpenITI.',
                'sample_text_ar' => 'كتاب جامع لتاريخ الأنبياء والسيرة النبوية والتاريخ الإسلامي.',
                'sample_text_fr' => 'Œuvre historique couvrant l\'histoire des prophètes et la Sîra.',
                'sample_text_en' => 'Comprehensive chronicle covering prophetic history and the Seerah.',
                'pages_ar' => [
                    "الصفحة 1 — خطبة الكتاب:\nالحمد لله الأول الآخر، الباطن الظاهر، الذي هو بكل شيء عليم. هذا كتاب نذكر فيه بحول الله وقوته ما يسّره من ذكر مبدأ المخلوقات وقصص الأنبياء وسيرة خاتم المرسلين ﷺ.",
                    "الصفحة 2 — من السيرة النبوية في البداية والنهاية:\nأفرد الحافظ ابن كثير أجزاءً موسعة للسيرة النبوية الشريفة وغزوات النبي ﷺ وفضائله وشمائله مستنداً إلى أصح المسانيد والصحاح."
                ],
                'source_url' => 'https://openiti.org/', 'source_name' => 'OpenITI Corpus', 'license_code' => 'CC-BY-NC-SA-4.0'
            ],
            [
                'id' => 7, 'category_slug' => 'tafsir', 'cat_ar' => 'التفسير', 'cat_fr' => 'Tafsir', 'cat_en' => 'Tafsir',
                'title_ar' => 'تفسير القرآن العظيم (تفسير ابن كثير)', 'title_fr' => 'Tafsir Ibn Kathir', 'title_en' => 'Tafsir Ibn Kathir',
                'author_ar' => 'الحافظ ابن كثير الدمشقي', 'author_fr' => 'Ibn Kathir', 'author_en' => 'Ibn Kathir',
                'description_ar' => 'من أصح كتب التفسير بالمأثور، يفسر القرآن بالقرآن ثم بالسنة وأقوال الصحابة.',
                'description_fr' => 'Référence majeure de l\'exégèse coranique par le Coran et la Sunna.',
                'description_en' => 'Renowned classical Tafsir explaining the Quran through Quran, Sunnah, and Sahabah.',
                'sample_text_ar' => 'أصح طرق التفسير أن يُفسر القرآن بالقرآن، فإن أعيانا ذلك فبالسنة.',
                'sample_text_fr' => 'La meilleure méthode d\'exégèse est d\'expliquer le Coran par le Coran.',
                'sample_text_en' => 'The best method of Tafsir is explaining the Quran by the Quran.',
                'pages_ar' => [
                    "الصفحة 1 — مقدمة في أصول التفسير:\nإن أصح الطرق في ذلك أن يُفسر القرآن بالقرآن، فما أُجمل في مكان فإنه قد بُسط في موضع آخر، فإن أعياك ذلك فعليك بالسنة فإنها شارحة للقرآن وموضحة له.",
                    "الصفحة 2 — تفسير سورة الإخلاص:\n﴿قُلْ هُوَ اللَّهُ أَحَدٌ﴾: أي هو الواحد الأحد الذي لا نظير له ولا وزير ولا شبيه، وهو الصمد الذي تصمد إليه الخلائق في حوائجها."
                ],
                'source_url' => 'https://quran.com/developers', 'source_name' => 'Quran Foundation API', 'license_code' => 'QURAN-FOUNDATION'
            ],
            [
                'id' => 8, 'category_slug' => 'tafsir', 'cat_ar' => 'التفسير', 'cat_fr' => 'Tafsir', 'cat_en' => 'Tafsir',
                'title_ar' => 'التفسير الميسر', 'title_fr' => 'Al-Tafsir Al-Muyassar', 'title_en' => 'Al-Tafsir Al-Muyassar',
                'author_ar' => 'نخبة من علماء التفسير', 'author_fr' => 'Comité de savants', 'author_en' => 'Committee of Scholars',
                'description_ar' => 'تفسير موجز وميسر لآيات القرآن الكريم بلغة واضحة قريبة الفهم للجميع.',
                'description_fr' => 'Exégèse concise et très accessible de l\'ensemble du Coran.',
                'description_en' => 'Concise and accessible Quran exegesis in clear modern Arabic.',
                'sample_text_ar' => 'تفسير ميسر لمعاني القرآن الكريم كاملاً.',
                'sample_text_fr' => 'Exégèse simplifiée du Saint Coran.',
                'sample_text_en' => 'Simplified exegesis of the Noble Quran.',
                'pages_ar' => [
                    "الصفحة 1 — سورة العصر:\n﴿وَالْعَصْرِ * إِنَّ الْإِنسَانَ لَفِي خُسْرٍ﴾: أقسم الله بالدهر على أن بني آدم في هلكة ونقصان، إلا الذين آمنوا وعملوا الصالحات وتواصوا بالحق وتواصوا بالصبر.",
                    "الصفحة 2 — سورة الكوثر:\n﴿إِنَّا أَعْطَيْنَاكَ الْكَوْثَرَ﴾: إنا أعطيناك يا محمد الخير الكثير في الدنيا والآخرة، ومنه نهر الكوثر في الجنة، فصلِّ لربك وحده وانحر نسكك له."
                ],
                'source_url' => 'https://alquran.cloud/api', 'source_name' => 'AlQuran Cloud / Tanzil', 'license_code' => 'TANZIL-TERMS'
            ],
            [
                'id' => 9, 'category_slug' => 'hadith', 'cat_ar' => 'الحديث الشريف', 'cat_fr' => 'Hadith', 'cat_en' => 'Hadith',
                'title_ar' => 'صحيح البخاري (مختارات)', 'title_fr' => 'Sahih al-Bukhari (Sélections)', 'title_en' => 'Sahih al-Bukhari (Selections)',
                'author_ar' => 'الإمام محمد بن إسماعيل البخاري', 'author_fr' => 'Imam al-Bukhari', 'author_en' => 'Imam al-Bukhari',
                'description_ar' => 'أصح كتاب بعد كتاب الله تعالى، يضم أحاديث العقيدة والعبادات والأخلاق والسيرة.',
                'description_fr' => 'Le recueil le plus authentique de la Sunna prophétique.',
                'description_en' => 'The most authentic collection of Prophetic traditions.',
                'sample_text_ar' => 'كتاب بدء الوحي: كيف كان بدء الوحي إلى رسول الله ﷺ.',
                'sample_text_fr' => 'Livre de la Révélation : Comment la révélation a commencé.',
                'sample_text_en' => 'Book of Revelation: How the Divine Revelation started.',
                'pages_ar' => [
                    "الصفحة 1 — كتاب بدء الوحي:\nعن أم المؤمنين عائشة رضي الله عنها أنها قالت: أول ما بُدئ به رسول الله ﷺ من الوحي الرؤيا الصالحة في النوم، فكان لا يرى رؤيا إلا جاءت مثل فلق الصبح.",
                    "الصفحة 2 — كتاب الإيمان:\nقال رسول الله ﷺ: «لا يؤمن أحدكم حتى يحب لأخيه ما يحب لنفسه» (رواه البخاري)."
                ],
                'source_url' => 'https://sunnah.com/bukhari', 'source_name' => 'Sunnah.com', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 10, 'category_slug' => 'hadith', 'cat_ar' => 'الحديث الشريف', 'cat_fr' => 'Hadith', 'cat_en' => 'Hadith',
                'title_ar' => 'صحيح مسلم (مختارات)', 'title_fr' => 'Sahih Muslim (Sélections)', 'title_en' => 'Sahih Muslim (Selections)',
                'author_ar' => 'الإمام مسلم بن الحجاج', 'author_fr' => 'Imam Muslim', 'author_en' => 'Imam Muslim',
                'description_ar' => 'ثاني أصح كتب الحديث النبوي الشريف مرتباً على الأبواب الفقهية والتربوية.',
                'description_fr' => 'Deuxième recueil le plus authentique de hadiths.',
                'description_en' => 'Second most authentic Hadith collection in Islam.',
                'sample_text_ar' => 'الدين النصيحة، قلنا لمن يا رسول الله؟ قال: لله ولكتابه ولرسوله.',
                'sample_text_fr' => 'La religion est le bon conseil (An-Nasiha).',
                'sample_text_en' => 'The religion is sincerity and good counsel.',
                'pages_ar' => [
                    "الصفحة 1 — كتاب الإيمان:\nعن تميم الداري رضي الله عنه أن النبي ﷺ قال: «الدين النصيحة». قلنا: لمن؟ قال: «لله، ولكتابه، ولرسوله، ولأئمة المسلمين وعامتهم» (رواه مسلم).",
                    "الصفحة 2 — كتاب البر والصلة:\nقال رسول الله ﷺ: «إن الله لا ينظر إلى صوركم وأموالكم، ولكن ينظر إلى قلوبكم وأعمالكم» (رواه مسلم)."
                ],
                'source_url' => 'https://sunnah.com/muslim', 'source_name' => 'Sunnah.com', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 11, 'category_slug' => 'seerah', 'cat_ar' => 'السيرة النبوية', 'cat_fr' => 'Sîra', 'cat_en' => 'Seerah',
                'title_ar' => 'السيرة النبوية لابن هشام', 'title_fr' => 'La Sîra d\'Ibn Hisham', 'title_en' => 'Seerah Ibn Hisham',
                'author_ar' => 'عبد الملك بن هشام', 'author_fr' => 'Ibn Hisham', 'author_en' => 'Ibn Hisham',
                'description_ar' => 'أقدم وأوثق مصادر السيرة النبوية المتداولة في التراث الإسلامي.',
                'description_fr' => 'L\'une des plus anciennes sources de la biographie prophétique.',
                'description_en' => 'One of the earliest and most foundational biographies of the Prophet ﷺ.',
                'sample_text_ar' => 'سيرة رسول الله ﷺ منذ ولادته وحتى وفاته.',
                'sample_text_fr' => 'Biographie complète du Messager d\'Allah ﷺ.',
                'sample_text_en' => 'Classical chronicle of the Prophet\'s life.',
                'pages_ar' => [
                    "الصفحة 1 — نسب رسول الله ﷺ:\nهو محمد بن عبد الله بن عبد المطلب بن هاشم بن عبد مناف، أشرف العرب نسباً وأكرمهم محتداً.",
                    "الصفحة 2 — بناء الكعبة والتحكيم:\nلما اختلفت قريش في وضع الحجر الأسود، رضوا بأول داخل فكان محمد ﷺ، فبسط رداءه ووضع الحجر ورفعوه جميعاً."
                ],
                'source_url' => 'https://shamela.ws/book/23833', 'source_name' => 'Al-Maktaba Al-Shamela', 'license_code' => 'PUBLIC-DOMAIN'
            ],
            [
                'id' => 12, 'category_slug' => 'tafsir', 'cat_ar' => 'العقيدة والفقه', 'cat_fr' => 'Aqeedah', 'cat_en' => 'Aqeedah',
                'title_ar' => 'الأصول الثلاثة وأدلتها', 'title_fr' => 'Les Trois Fondements', 'title_en' => 'The Three Fundamental Principles',
                'author_ar' => 'مختصر في العقيدة الإسلامية', 'author_fr' => 'Précis de croyance', 'author_en' => 'Concise Creed Treatise',
                'description_ar' => 'رسالة مختصرة ومؤصلة بالأدلة من القرآن والسنة في معرفة العبد ربه ودينه ونبيه ﷺ.',
                'description_fr' => 'Épître concise sur la connaissance d\'Allah, de l\'Islam et du Prophète ﷺ.',
                'description_en' => 'Concise treatise on knowing Allah, Islam, and Prophet Muhammad ﷺ.',
                'sample_text_ar' => 'اعلم رحمك الله أنه يجب علينا تعلم أربع مسائل: العلم، والعمل به، والدعوة إليه، والصبر على الأذى فيه.',
                'sample_text_fr' => 'Sache qu\'il nous incombe d\'apprendre quatre questions essentielles...',
                'sample_text_en' => 'Know that it is obligatory upon us to learn four matters...',
                'pages_ar' => [
                    "الصفحة 1 — المسائل الأربع:\nاعلم رحمك الله أنه يجب علينا تعلم أربع مسائل: الأولى: العلم وهو معرفة الله ومعرفة نبيه ومعرفة دين الإسلام بالأدلة. الثانية: العمل به. الثالثة: الدعوة إليه. الرابعة: الصبر على الأذى فيه.",
                    "الصفحة 2 — الأصول الثلاثة:\nمعرفة العبد ربه، ودينه، ونبيه محمداً ﷺ."
                ],
                'source_url' => 'https://archive.org/', 'source_name' => 'Internet Archive', 'license_code' => 'PUBLIC-DOMAIN'
            ],
        ];
        $impBooks = __DIR__ . '/../storage/imported_books.json';
        if (file_exists($impBooks)) {
            $imp = json_decode(file_get_contents($impBooks) ?: '[]', true) ?: [];
            foreach ($imp as $row) {
                if (($row['status'] ?? 'published') === 'published') {
                    $books[] = $row;
                }
            }
        }
        if ($catSlug) {
            $books = array_values(array_filter($books, fn($b) => $b['category_slug'] === $catSlug));
        }
        if ($search) {
            $q = mb_strtolower($search);
            $books = array_values(array_filter($books, fn($b) =>
                str_contains(mb_strtolower($b['title_ar']), $q) ||
                str_contains(mb_strtolower($b['title_fr']), $q) ||
                str_contains(mb_strtolower($b['title_en']), $q) ||
                str_contains(mb_strtolower($b['author_ar']), $q)
            ));
        }
        return $books;
    }

    public static function getAudioTracks(?string $category = null): array
    {
        $pdo = Database::connection();
        if ($pdo) {
            $sql = 'SELECT * FROM audio_tracks WHERE status = "published"';
            $params = [];
            if ($category) {
                $sql .= ' AND category = ?';
                $params[] = $category;
            }
            $sql .= ' ORDER BY id';
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }
        return [
            ['id' => 1, 'category' => 'quran', 'title_ar' => 'سورة الفاتحة — تلاوة خاشعة', 'title_fr' => 'Sourate Al-Fatiha', 'title_en' => 'Surah Al-Fatihah', 'speaker_ar' => 'مشاري راشد العفاسي', 'speaker_fr' => 'Mishary Alafasy', 'speaker_en' => 'Mishary Alafasy', 'audio_url' => 'https://download.quranicaudio.com/quran/mishaari_raashid_al_3afaasee/001.mp3', 'duration_seconds' => 48],
            ['id' => 2, 'category' => 'quran', 'title_ar' => 'سورة الملك — تلاوة كاملة', 'title_fr' => 'Sourate Al-Mulk', 'title_en' => 'Surah Al-Mulk', 'speaker_ar' => 'ماهر المعيقلي', 'speaker_fr' => 'Maher Al-Muaiqly', 'speaker_en' => 'Maher Al-Muaiqly', 'audio_url' => 'https://download.quranicaudio.com/quran/maher_almuaiqly/067.mp3', 'duration_seconds' => 480],
            ['id' => 3, 'category' => 'quran', 'title_ar' => 'سورة الكهف — تلاوة مرتلة', 'title_fr' => 'Sourate Al-Kahf', 'title_en' => 'Surah Al-Kahf', 'speaker_ar' => 'عبد الباسط عبد الصمد', 'speaker_fr' => 'Abdulbasit Abdussamad', 'speaker_en' => 'Abdulbasit Abdussamad', 'audio_url' => 'https://download.quranicaudio.com/quran/abdul_basit_murattal/018.mp3', 'duration_seconds' => 1920],
            ['id' => 4, 'category' => 'quran', 'title_ar' => 'سورة الرحمن — تلاوة مرتلة', 'title_fr' => 'Sourate Ar-Rahman', 'title_en' => 'Surah Ar-Rahman', 'speaker_ar' => 'محمود خليل الحصري', 'speaker_fr' => 'Mahmoud Al-Husary', 'speaker_en' => 'Mahmoud Al-Husary', 'audio_url' => 'https://download.quranicaudio.com/quran/mahmood_khaleel_al-husaree/055.mp3', 'duration_seconds' => 660],
            ['id' => 5, 'category' => 'quran', 'title_ar' => 'سورة يس — تلاوة خاشعة', 'title_fr' => 'Sourate Ya-Sin', 'title_en' => 'Surah Ya-Sin', 'speaker_ar' => 'سعد الغامدي', 'speaker_fr' => 'Saad Al-Ghamdi', 'speaker_en' => 'Saad Al-Ghamdi', 'audio_url' => 'https://download.quranicaudio.com/quran/sa3d_al-ghaamidi/complete/036.mp3', 'duration_seconds' => 980],
            ['id' => 6, 'category' => 'quran', 'title_ar' => 'سورة الواقعة — تلاوة خاشعة', 'title_fr' => 'Sourate Al-Waqi\'ah', 'title_en' => 'Surah Al-Waqi\'ah', 'speaker_ar' => 'ياسر الدوسري', 'speaker_fr' => 'Yasser Al-Dosari', 'speaker_en' => 'Yasser Al-Dosari', 'audio_url' => 'https://download.quranicaudio.com/quran/yasser_ad-dussary/056.mp3', 'duration_seconds' => 620],
        ];
    }
}
