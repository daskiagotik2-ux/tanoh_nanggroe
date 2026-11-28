<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private const DISTRICTS = [
        'Aceh Tengah',
        'Bener Meriah',
        'Aceh Tenggara',
        'Aceh Utara',
        'Aceh Besar',
        'Pidie',
    ];

    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('district')->nullable()->after('address');
        });

        foreach (self::DISTRICTS as $district) {
            DB::table('shops')
                ->where('address', 'like', '%' . $district . '%')
                ->update(['district' => $district]);
        }
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn('district');
        });
    }
};
