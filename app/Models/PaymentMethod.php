<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    // Never store full card numbers or CVV. Use a payment gateway token (Stripe/Midtrans/Xendit).
    protected $fillable = ['user_id', 'type', 'brand', 'holder_name', 'last4', 'expiry', 'gateway_token', 'is_default'];
    protected $hidden = ['gateway_token'];
    protected $casts = ['is_default' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}
