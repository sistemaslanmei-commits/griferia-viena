<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (Service $service): void {
            if ($service->isDirty('image') && ($old = $service->getOriginal('image'))) {
                Storage::disk('public')->delete($old);
            }
        });

        static::deleting(function (Service $service): void {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
        });
    }
}