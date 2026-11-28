<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('label');               // Home, Office
            $t->string('street');
            $t->string('city');
            $t->string('postal_code', 20)->nullable();
            $t->string('country')->default('Indonesia');
            $t->decimal('latitude', 10, 7)->nullable();
            $t->decimal('longitude', 10, 7)->nullable();
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('addresses'); }
};
