<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_servis', function (Blueprint $table) {
            $table->id(); // Ini akan menjadi 'No' secara otomatis
            $table->string('nopol'); // Relasi ke armada yang mana
            $table->date('tanggal');
            $table->string('nama_supir');
            $table->text('deskripsi');
            $table->string('kategori');
            $table->integer('harga_barang')->default(0);
            $table->integer('tarif_jasa')->default(0);
            $table->integer('total')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_servis');
    }
};