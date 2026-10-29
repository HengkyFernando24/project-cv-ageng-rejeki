<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gaji_kulis', function (Blueprint $table) {
            $table->id(); // Bertindak sebagai 'no'
            $table->string('nama_kuli'); // Untuk identifier grouping
            $table->date('tanggal');
            $table->string('keterangan');
            $table->double('tonase', 10, 2);
            $table->decimal('tarif', 15, 2);
            $table->decimal('total', 15, 2); // Hasil kali tonase * tarif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_kulis');
    }
};