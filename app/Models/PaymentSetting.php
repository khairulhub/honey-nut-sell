<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $table = 'payment_settings';

    protected $fillable = [
        'key', 'label_en', 'label_bn',
        'value', 'instructions_en', 'instructions_bn',
        'is_active', 'group', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function label($locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->label_bn : $this->label_en;
    }

    public function instructions($locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->instructions_bn : $this->instructions_en;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    /* ---- static helpers ---- */

    public static function get(string $key, $default = null)
    {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
