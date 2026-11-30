<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id',
        'product_name_en', 'product_name_bn', 'product_image',
        'price', 'quantity', 'subtotal',
    ];

    protected $casts = [
        'price'    => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function name($locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        return $locale === 'bn' ? $this->product_name_bn : $this->product_name_en;
    }
}
