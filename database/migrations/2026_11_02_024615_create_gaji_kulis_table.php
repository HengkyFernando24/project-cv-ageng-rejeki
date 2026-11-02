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
            $table->date('tanggal');
            $table->string('pekerjaan');
            $table->decimal('tonase', 15, 2)->nullable();
            $table->decimal('tarif', 15, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('total', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji_kulis');
    }
};