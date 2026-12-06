<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'slug',
        'name_en', 'name_bn',
        'description_en', 'description_bn',
        'short_description_en', 'short_description_bn',
        'price', 'discount_price',
        'unit_en', 'unit_bn', 'weight_grams',
        'stock', 'image', 'gallery',
        'is_featured', 'is_favorite', 'is_new', 'is_upcoming',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'price'         => 'decimal:2',
        'discount_price'=> 'decimal:2',
        'gallery'       => 'array',
        'is_featured'   => 'boolean',
        'is_favorite'   => 'boolean',
        'is_new'        => 'boolean',
        'is_upcoming'   => 'boolean',
        'is_active'     => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name_en.'-'.Str::random(6));
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function name($locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->name_bn : $this->name_en;
    }

    public function description($locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->description_bn : $this->description_en;
    }

    public function shortDescription($locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->short_description_bn : $this->short_description_en;
    }

    public function unit($locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->unit_bn : $this->unit_en;
    }

    public function effectivePrice(): float
    {
        return $this->discount_price && $this->discount_price > 0
            ? (float) $this->discount_price
            : (float) $this->price;
    }

    public function hasDiscount(): bool
    {
        return $this->discount_price && $this->discount_price > 0 && $this->discount_price < $this->price;
    }

    public function discountPercent(): int
    {
        if (!$this->hasDiscount()) return 0;
        return (int) round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeFavorite($query)
    {
        return $query->where('is_favorite', true);
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_new', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('is_upcoming', true);
    }
}
