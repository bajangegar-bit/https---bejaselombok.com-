<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TranslationSetting;

class TranslationSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            // Default language (enabled by default)
            [
                'language_code' => 'id',
                'language_name' => 'Bahasa Indonesia',
                'flag_url' => 'https://flagcdn.com/w20/id.png',
                'is_enabled' => true,
                'is_default' => true,
            ],
            
            // Popular languages (enabled by default)
            [
                'language_code' => 'en',
                'language_name' => 'English',
                'flag_url' => 'https://flagcdn.com/w20/us.png',
                'is_enabled' => true,
                'is_default' => false,
            ],
            [
                'language_code' => 'zh',
                'language_name' => '中文 (Chinese)',
                'flag_url' => 'https://flagcdn.com/w20/cn.png',
                'is_enabled' => true,
                'is_default' => false,
            ],
            [
                'language_code' => 'ja',
                'language_name' => '日本語 (Japanese)',
                'flag_url' => 'https://flagcdn.com/w20/jp.png',
                'is_enabled' => true,
                'is_default' => false,
            ],
            
            // Other languages (disabled by default)
            [
                'language_code' => 'ko',
                'language_name' => '한국어 (Korean)',
                'flag_url' => 'https://flagcdn.com/w20/kr.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ar',
                'language_name' => 'العربية (Arabic)',
                'flag_url' => 'https://flagcdn.com/w20/sa.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'es',
                'language_name' => 'Español (Spanish)',
                'flag_url' => 'https://flagcdn.com/w20/es.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'fr',
                'language_name' => 'Français (French)',
                'flag_url' => 'https://flagcdn.com/w20/fr.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'de',
                'language_name' => 'Deutsch (German)',
                'flag_url' => 'https://flagcdn.com/w20/de.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'pt',
                'language_name' => 'Português (Portuguese)',
                'flag_url' => 'https://flagcdn.com/w20/pt.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ru',
                'language_name' => 'Русский (Russian)',
                'flag_url' => 'https://flagcdn.com/w20/ru.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'hi',
                'language_name' => 'हिन्दी (Hindi)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'th',
                'language_name' => 'ไทย (Thai)',
                'flag_url' => 'https://flagcdn.com/w20/th.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'vi',
                'language_name' => 'Tiếng Việt (Vietnamese)',
                'flag_url' => 'https://flagcdn.com/w20/vn.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ms',
                'language_name' => 'Bahasa Melayu (Malay)',
                'flag_url' => 'https://flagcdn.com/w20/my.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'it',
                'language_name' => 'Italiano (Italian)',
                'flag_url' => 'https://flagcdn.com/w20/it.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'nl',
                'language_name' => 'Nederlands (Dutch)',
                'flag_url' => 'https://flagcdn.com/w20/nl.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'pl',
                'language_name' => 'Polski (Polish)',
                'flag_url' => 'https://flagcdn.com/w20/pl.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'tr',
                'language_name' => 'Türkçe (Turkish)',
                'flag_url' => 'https://flagcdn.com/w20/tr.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'sv',
                'language_name' => 'Svenska (Swedish)',
                'flag_url' => 'https://flagcdn.com/w20/se.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'da',
                'language_name' => 'Dansk (Danish)',
                'flag_url' => 'https://flagcdn.com/w20/dk.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'no',
                'language_name' => 'Norsk (Norwegian)',
                'flag_url' => 'https://flagcdn.com/w20/no.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'fi',
                'language_name' => 'Suomi (Finnish)',
                'flag_url' => 'https://flagcdn.com/w20/fi.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'cs',
                'language_name' => 'Čeština (Czech)',
                'flag_url' => 'https://flagcdn.com/w20/cz.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'sk',
                'language_name' => 'Slovenčina (Slovak)',
                'flag_url' => 'https://flagcdn.com/w20/sk.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'hu',
                'language_name' => 'Magyar (Hungarian)',
                'flag_url' => 'https://flagcdn.com/w20/hu.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ro',
                'language_name' => 'Română (Romanian)',
                'flag_url' => 'https://flagcdn.com/w20/ro.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'bg',
                'language_name' => 'Български (Bulgarian)',
                'flag_url' => 'https://flagcdn.com/w20/bg.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'hr',
                'language_name' => 'Hrvatski (Croatian)',
                'flag_url' => 'https://flagcdn.com/w20/hr.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'sr',
                'language_name' => 'Српски (Serbian)',
                'flag_url' => 'https://flagcdn.com/w20/rs.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'sl',
                'language_name' => 'Slovenščina (Slovenian)',
                'flag_url' => 'https://flagcdn.com/w20/si.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'et',
                'language_name' => 'Eesti (Estonian)',
                'flag_url' => 'https://flagcdn.com/w20/ee.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'lv',
                'language_name' => 'Latviešu (Latvian)',
                'flag_url' => 'https://flagcdn.com/w20/lv.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'lt',
                'language_name' => 'Lietuvių (Lithuanian)',
                'flag_url' => 'https://flagcdn.com/w20/lt.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'he',
                'language_name' => 'עברית (Hebrew)',
                'flag_url' => 'https://flagcdn.com/w20/il.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'fa',
                'language_name' => 'فارسی (Persian)',
                'flag_url' => 'https://flagcdn.com/w20/ir.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ur',
                'language_name' => 'اردو (Urdu)',
                'flag_url' => 'https://flagcdn.com/w20/pk.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'bn',
                'language_name' => 'বাংলা (Bengali)',
                'flag_url' => 'https://flagcdn.com/w20/bd.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ta',
                'language_name' => 'தமிழ் (Tamil)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'te',
                'language_name' => 'తెలుగు (Telugu)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'mr',
                'language_name' => 'मराठी (Marathi)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'gu',
                'language_name' => 'ગુજરાતી (Gujarati)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'kn',
                'language_name' => 'ಕನ್ನಡ (Kannada)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ml',
                'language_name' => 'മലയാളം (Malayalam)',
                'flag_url' => 'https://flagcdn.com/w20/in.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'si',
                'language_name' => 'සිංහල (Sinhala)',
                'flag_url' => 'https://flagcdn.com/w20/lk.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ne',
                'language_name' => 'नेपाली (Nepali)',
                'flag_url' => 'https://flagcdn.com/w20/np.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'my',
                'language_name' => 'မြန်မာ (Myanmar)',
                'flag_url' => 'https://flagcdn.com/w20/mm.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'km',
                'language_name' => 'ខ្មែរ (Khmer)',
                'flag_url' => 'https://flagcdn.com/w20/kh.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'lo',
                'language_name' => 'ລາວ (Lao)',
                'flag_url' => 'https://flagcdn.com/w20/la.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'ka',
                'language_name' => 'ქართული (Georgian)',
                'flag_url' => 'https://flagcdn.com/w20/ge.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'am',
                'language_name' => 'አማርኛ (Amharic)',
                'flag_url' => 'https://flagcdn.com/w20/et.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
            [
                'language_code' => 'sw',
                'language_name' => 'Kiswahili (Swahili)',
                'flag_url' => 'https://flagcdn.com/w20/ke.png',
                'is_enabled' => false,
                'is_default' => false,
            ],
        ];

        foreach ($languages as $language) {
            TranslationSetting::updateOrCreate(
                ['language_code' => $language['language_code']],
                $language
            );
        }
    }
}
