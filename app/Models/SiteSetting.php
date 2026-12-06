<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'label_en', 'label_bn', 'group', 'type'];

    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, $value, array $extra = []): void
    {
        static::updateOrCreate(['key' => $key], array_merge(['value' => $value], $extra));
    }

    public static function getGroup(string $group)
    {
        return static::where('group', $group)->get()->pluck('value', 'key');
    }
}
