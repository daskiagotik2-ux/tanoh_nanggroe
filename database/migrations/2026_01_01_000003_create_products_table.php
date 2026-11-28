<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->text('description')->nullable();
            $t->decimal('price', 10, 2);
            $t->string('unit')->default('kg');
            $t->unsignedTinyInteger('discount_percent')->default(0);
            $t->string('delivery_time')->default('20-30 min');
            $t->string('weight')->default('1 kg');
            $t->boolean('is_organic')->default(false);
            $t->decimal('rating', 2, 1)->default(4.5);
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('products'); }
};
