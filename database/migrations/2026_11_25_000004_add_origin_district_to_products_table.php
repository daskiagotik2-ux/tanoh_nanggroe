<?php

use App\Models\Shop;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('origin_district')->nullable()->after('seller_id');
        });

        $products = DB::table('products')
            ->leftJoin('shops', 'products.seller_id', '=', 'shops.seller_id')
            ->select('products.id', 'shops.district', 'shops.address')
            ->get();

        foreach ($products as $product) {
            $district = in_array($product->district, Shop::FRUIT_DISTRICTS, true)
                ? $product->district
                : null;

            if ($district === null) {
                foreach (Shop::FRUIT_DISTRICTS as $knownDistrict) {
                    if ($product->address && stripos($product->address, $knownDistrict) !== false) {
                        $district = $knownDistrict;
                        break;
                    }
                }
            }

            if ($district !== null) {
                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['origin_district' => $district]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('origin_district');
        });
    }
};
