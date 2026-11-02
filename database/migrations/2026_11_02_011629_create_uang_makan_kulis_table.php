<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Menghapus tabel lama jika nyangkut di database (menghindari error already exists)
        Schema::dropIfExists('uang_makan_kulis');

        // Membuat tabel baru yang berdiri sendiri
        Schema::create('uang_makan_kulis', function (Blueprint $table) {
            $table->id();
            // Menggunakan string biasa agar tidak terikat relasi ke tabel apapun
            $table->string('nama_kuli'); 
            $table->date('tanggal');
            $table->integer('nominal');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('uang_makan_kulis');
    }
};