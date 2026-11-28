<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'seller_id', 'address_id', 'code', 'title', 'status', 'total', 'payment_method',
        'payment_status', 'payment_proof', 'payment_verified_at', 'ordered_at',
        'guest_name', 'guest_phone', 'guest_email', 'guest_address', 'province', 'city', 'district', 'village',
        'postal_code', 'shipping_method', 'shipping_cost', 'discount', 'note',
    ];
    protected $casts = [
        'ordered_at' => 'datetime',
        'payment_verified_at' => 'datetime',
        'total' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount' => 'decimal:2',
    ];

    // status: processing | on_the_way | delivered | cancelled
    public function user() { return $this->belongsTo(User::class); }
    public function address() { return $this->belongsTo(Address::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function seller() { return $this->belongsTo(User::class, 'seller_id'); }
}
