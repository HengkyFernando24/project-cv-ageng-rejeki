<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gaji_kulis', function (Blueprint $table) {
            // Bon opsional: default 0 jika tidak ada
            $table->decimal('bon', 15, 2)->default(0)->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('gaji_kulis', function (Blueprint $table) {
            $table->dropColumn('bon');
        });
    }
};