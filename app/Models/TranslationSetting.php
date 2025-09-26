<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranslationSetting extends Model
{
    protected $fillable = [
        'language_code',
        'language_name',
        'flag_url',
        'is_enabled',
        'is_default',
        'sort_order'
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('language_name');
    }

    public static function getEnabledLanguages()
    {
        return self::enabled()->ordered()->get();
    }

    public static function getDefaultLanguage()
    {
        return self::where('is_default', true)->first() ?: self::where('language_code', 'id')->first();
    }
}
