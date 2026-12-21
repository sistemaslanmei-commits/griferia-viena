<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'technical_specifications',
        'image',
        'images',
        'datasheet',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'technical_specifications' => 'array',
            'images' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    protected static function booted(): void
    {
        static::updating(function (Product $product): void {
            foreach (['image', 'datasheet'] as $field) {
                if ($product->isDirty($field) && ($old = $product->getOriginal($field))) {
                    Storage::disk('public')->delete($old);
                }
            }

            if ($product->isDirty('images')) {
                $oldImages = (array) ($product->getOriginal('images') ?? []);
                $newImages = (array) ($product->images ?? []);
                $removed = array_diff($oldImages, $newImages);

                if (! empty($removed)) {
                    Storage::disk('public')->delete(array_values($removed));
                }
            }
        });

        static::deleting(function (Product $product): void {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            if ($product->datasheet) {
                Storage::disk('public')->delete($product->datasheet);
            }

            if (! empty($product->images)) {
                Storage::disk('public')->delete((array) $product->images);
            }
        });
    }
}