<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('history_mobils', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('nama_sopir');
        $table->string('nopol');
        $table->string('asal');
        $table->string('tujuan');
        $table->string('muatan')->nullable(); // Boleh kosong
        $table->integer('tonase')->default(0);
        $table->string('sumber_uang_jalan')->nullable();
        $table->bigInteger('ongkos')->default(0);
        $table->bigInteger('uang_jalan')->default(0);
        $table->bigInteger('pendapatan')->default(0);
        $table->text('keterangan')->nullable(); // Boleh kosong
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_mobils');
    }
};
