<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TranslationSetting;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    /**
     * Display translation settings.
     */
    public function index()
    {
        $translations = TranslationSetting::ordered()->get();
        $availableLanguages = $this->getAvailableLanguages();
        
        return view('admin.translations.index', compact('translations', 'availableLanguages'));
    }

    /**
     * Update translation settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'enabled_languages' => 'array',
            'enabled_languages.*' => 'string|max:5', 
        ]);

        $enabledLanguages = $request->enabled_languages ?? []; 
 
        $availableLanguages = $this->getAvailableLanguages();

        // Create or update translation settings
        foreach ($availableLanguages as $code => $data) {
            $isEnabled = in_array($code, $enabledLanguages); 

            TranslationSetting::updateOrCreate(
                ['language_code' => $code],
                [
                    'language_name' => $data['name'],
                    'flag_url' => $data['flag'],
                    'is_enabled' => $isEnabled, 
                    'sort_order' => array_search($code, $enabledLanguages) !== false ? array_search($code, $enabledLanguages) : 999
                ]
            );
        }

        // Disable languages that are not selected
        TranslationSetting::whereNotIn('language_code', $enabledLanguages)
            ->update(['is_enabled' => false, 'is_default' => false]);

        return redirect()->route('admin.translations.index')
            ->with('success', 'Pengaturan bahasa berhasil diperbarui!');
    }

    /**
     * Reset to default settings.
     */
    public function reset()
    {
        // Delete all existing settings
        TranslationSetting::truncate();

        // Create default settings
        TranslationSetting::create([
            'language_code' => 'id',
            'language_name' => 'Bahasa Indonesia',
            'flag_url' => 'https://flagcdn.com/w40/id.png',
            'is_enabled' => true,
            'is_default' => true,
            'sort_order' => 0
        ]);

        TranslationSetting::create([
            'language_code' => 'en',
            'language_name' => 'English',
            'flag_url' => 'https://flagcdn.com/w40/us.png',
            'is_enabled' => true,
            'is_default' => false,
            'sort_order' => 1
        ]);

        return redirect()->route('admin.translations.index')
            ->with('success', 'Pengaturan bahasa berhasil direset ke default!');
    }

    /**
     * Get available languages with their data.
     */
    private function getAvailableLanguages()
    {
        return [
            'id' => ['name' => 'Bahasa Indonesia', 'flag' => 'https://flagcdn.com/w40/id.png'],
            'en' => ['name' => 'English', 'flag' => 'https://flagcdn.com/w40/us.png'],
            'ar' => ['name' => 'العربية', 'flag' => 'https://flagcdn.com/w40/sa.png'],
            'zh' => ['name' => '中文', 'flag' => 'https://flagcdn.com/w40/cn.png'],
            'fr' => ['name' => 'Français', 'flag' => 'https://flagcdn.com/w40/fr.png'],
            'de' => ['name' => 'Deutsch', 'flag' => 'https://flagcdn.com/w40/de.png'],
            'es' => ['name' => 'Español', 'flag' => 'https://flagcdn.com/w40/es.png'],
            'pt' => ['name' => 'Português', 'flag' => 'https://flagcdn.com/w40/pt.png'],
            'ru' => ['name' => 'Русский', 'flag' => 'https://flagcdn.com/w40/ru.png'],
            'ja' => ['name' => '日本語', 'flag' => 'https://flagcdn.com/w40/jp.png'],
            'ko' => ['name' => '한국어', 'flag' => 'https://flagcdn.com/w40/kr.png'],
            'hi' => ['name' => 'हिन्दी', 'flag' => 'https://flagcdn.com/w40/in.png'],
            'th' => ['name' => 'ไทย', 'flag' => 'https://flagcdn.com/w40/th.png'],
            'vi' => ['name' => 'Tiếng Việt', 'flag' => 'https://flagcdn.com/w40/vn.png'],
            'ms' => ['name' => 'Bahasa Melayu', 'flag' => 'https://flagcdn.com/w40/my.png'],
            'nl' => ['name' => 'Nederlands', 'flag' => 'https://flagcdn.com/w40/nl.png'],
            'it' => ['name' => 'Italiano', 'flag' => 'https://flagcdn.com/w40/it.png'],
            'tr' => ['name' => 'Türkçe', 'flag' => 'https://flagcdn.com/w40/tr.png'],
        ];
    }
}
