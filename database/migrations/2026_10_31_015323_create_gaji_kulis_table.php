<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji_kulis', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->index();          // induk data
            $table->string('pekerjaan');               // nama pekerjaan
            $table->decimal('tonase', 12, 2);          // Kg
            $table->decimal('tarif', 15, 2);           // Rp per Kg
            $table->decimal('total', 15, 2);           // tonase * tarif
            $table->string('keterangan')->nullable();  // catatan / nama kuli
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_kulis');
    }
};