<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    protected static function booted(): void
    {
        static::updating(function (Brand $brand): void {
            if ($brand->isDirty('logo') && ($old = $brand->getOriginal('logo'))) {
                Storage::disk('public')->delete($old);
            }
        });

        static::deleting(function (Brand $brand): void {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
        });
    }
}