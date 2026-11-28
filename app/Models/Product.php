<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'origin_district', 'name', 'slug', 'image', 'description', 'price', 'unit',
        'discount_percent', 'delivery_time', 'weight', 'is_organic', 'rating',
        'seller_id', 'stock', 'is_active',
    ];

    protected $casts = ['is_organic' => 'boolean', 'is_active' => 'boolean', 'price' => 'decimal:2'];
    protected $appends = ['final_price'];

    public function category() { return $this->belongsTo(Category::class); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }

    public function getFinalPriceAttribute(): float
    {
        return round($this->price * (1 - $this->discount_percent / 100), 2);
    }
}
