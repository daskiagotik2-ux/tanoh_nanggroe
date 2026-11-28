<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private const CATEGORY_NAMES = [
        'fruits' => 'Buah Segar',
        'veggie' => 'Sayuran Segar',
        'organic' => 'Organik',
        'other' => 'Olahan Lokal',
    ];

    public function up(): void
    {
        foreach (self::CATEGORY_NAMES as $slug => $name) {
            DB::table('categories')
                ->where('slug', $slug)
                ->update(['name' => $name, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach ([
            'fruits' => 'Fruits',
            'veggie' => 'Veggie',
            'organic' => 'Organic',
            'other' => 'Other',
        ] as $slug => $name) {
            DB::table('categories')
                ->where('slug', $slug)
                ->update(['name' => $name, 'updated_at' => now()]);
        }
    }
};
