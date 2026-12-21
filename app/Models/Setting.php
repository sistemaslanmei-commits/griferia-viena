<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'phone',
        'whatsapp',
        'email',
        'address',
        'logo',
        'home_banner',
        'about_banner',
        'contact_banner',
        'catalogo_banner',
        'services_banner',
        'brands_banner',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'tiktok_url',
    ];

    protected static array $fileFields = [
        'logo',
        'home_banner',
        'about_banner',
        'contact_banner',
        'catalogo_banner',
        'services_banner',
        'brands_banner',
    ];

    protected static function booted(): void
    {
        static::updating(function (Setting $setting): void {
            foreach (static::$fileFields as $field) {
                if ($setting->isDirty($field) && ($old = $setting->getOriginal($field))) {
                    Storage::disk('public')->delete($old);
                }
            }
        });

        static::deleting(function (Setting $setting): void {
            foreach (static::$fileFields as $field) {
                if ($setting->{$field}) {
                    Storage::disk('public')->delete($setting->{$field});
                }
            }
        });
    }
}