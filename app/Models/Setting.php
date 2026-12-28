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
        'home_banners',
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

    protected function casts(): array
    {
        return [
            'home_banners' => 'array',
        ];
    }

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

            if ($setting->isDirty('home_banners')) {
                $oldBanners = (array) ($setting->getOriginal('home_banners') ?? []);
                $newBanners = (array) ($setting->home_banners ?? []);
                $removed = array_diff($oldBanners, $newBanners);

                if (! empty($removed)) {
                    Storage::disk('public')->delete(array_values($removed));
                }
            }
        });

        static::deleting(function (Setting $setting): void {
            foreach (static::$fileFields as $field) {
                if ($setting->{$field}) {
                    Storage::disk('public')->delete($setting->{$field});
                }
            }

            if (! empty($setting->home_banners)) {
                Storage::disk('public')->delete((array) $setting->home_banners);
            }
        });
    }
}