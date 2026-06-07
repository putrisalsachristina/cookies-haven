<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'discount_percentage',
        'image',
        'description',
        'is_best_seller',
        'stock',
    ];

    protected $casts = [
        'price' => 'integer',
        'discount_percentage' => 'integer',
        'is_best_seller' => 'boolean',
        'stock' => 'integer',
    ];

    public function getDiscountedPriceAttribute()
    {
        if ($this->discount_percentage <= 0) {
            return $this->price;
        }

        return (int) round($this->price * (100 - $this->discount_percentage) / 100);
    }

    public function getHasDiscountAttribute()
    {
        return $this->discount_percentage > 0;
    }
}

