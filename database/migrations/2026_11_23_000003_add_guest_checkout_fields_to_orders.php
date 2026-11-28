<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('seller_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->string('guest_name')->nullable()->after('title');
            $table->string('guest_phone')->nullable()->after('guest_name');
            $table->string('guest_email')->nullable()->after('guest_phone');
            $table->text('guest_address')->nullable()->after('guest_email');
            $table->string('province')->nullable()->after('guest_address');
            $table->string('city')->nullable()->after('province');
            $table->string('district')->nullable()->after('city');
            $table->string('village')->nullable()->after('district');
            $table->string('postal_code')->nullable()->after('village');
            $table->string('shipping_method')->nullable()->after('postal_code');
            $table->decimal('shipping_cost', 10, 2)->default(0)->after('shipping_method');
            $table->decimal('discount', 10, 2)->default(0)->after('shipping_cost');
            $table->text('note')->nullable()->after('discount');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('seller_id');
            $table->dropColumn([
                'guest_name', 'guest_phone', 'guest_email', 'guest_address',
                'province', 'city', 'district', 'village', 'postal_code',
                'shipping_method', 'shipping_cost', 'discount', 'note',
            ]);
        });
    }
};
