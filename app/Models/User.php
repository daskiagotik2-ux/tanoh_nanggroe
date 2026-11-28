<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'avatar', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function addresses() { return $this->hasMany(Address::class); }
    public function paymentMethods() { return $this->hasMany(PaymentMethod::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function shop() { return $this->hasOne(Shop::class, 'seller_id'); }
    public function products() { return $this->hasMany(Product::class, 'seller_id'); }
    public function sellerOrders() { return $this->hasMany(Order::class, 'seller_id'); }
}
