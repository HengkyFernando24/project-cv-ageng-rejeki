<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gaji_kulis', function (Blueprint $table) {
            $table->decimal('tonase', 12, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        // Gagal jika sudah ada baris dengan tonase NULL
        Schema::table('gaji_kulis', function (Blueprint $table) {
            $table->decimal('tonase', 12, 2)->nullable(false)->change();
        });
    }
};