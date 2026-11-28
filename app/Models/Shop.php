<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    public const FRUIT_DISTRICTS = [
        'Aceh Tengah',
        'Bener Meriah',
        'Aceh Tenggara',
        'Aceh Utara',
        'Aceh Besar',
        'Pidie',
    ];

    protected $fillable = [
        'seller_id', 'name', 'slug', 'description', 'address', 'district', 'phone', 'logo',
        'verification_status', 'verified_at',
    ];

    protected $casts = ['verified_at' => 'datetime'];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id', 'seller_id');
    }

    public function getFruitDistrictAttribute(): ?string
    {
        if (in_array($this->district, self::FRUIT_DISTRICTS, true)) {
            return $this->district;
        }

        foreach (self::FRUIT_DISTRICTS as $district) {
            if ($this->address && stripos($this->address, $district) !== false) {
                return $district;
            }
        }

        return null;
    }

    public function getDirectoryImageAttribute(): string
    {
        $districtImages = [
            'Aceh Tengah' => 'aceh-tengah-landmark.png',
            'Bener Meriah' => 'bener-meriah-landmark.png',
            'Aceh Tenggara' => 'aceh-tenggara-landmark.png',
            'Aceh Utara' => 'aceh-utara-landmark.png',
            'Aceh Besar' => 'aceh-besar-landmark.png',
            'Pidie' => 'pidie-landmark.png',
        ];

        return $districtImages[$this->fruit_district ?? ''] ?? 'aceh-fruit-garden.png';
    }
}
