<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'slug', 'name_en', 'name_bn',
        'description_en', 'description_bn',
        'image', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name_en.'-'.Str::random(6));
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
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
}
