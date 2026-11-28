<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type');                 // card | apple_pay | google_pay | cod
            $t->string('brand')->nullable();    // visa, mastercard
            $t->string('holder_name')->nullable();
            $t->string('last4', 4)->nullable();
            $t->string('expiry', 5)->nullable(); // MM/YY
            $t->string('gateway_token')->nullable();
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('payment_methods'); }
};
