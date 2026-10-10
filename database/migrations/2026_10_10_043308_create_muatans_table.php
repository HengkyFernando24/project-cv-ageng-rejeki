<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('muatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // Nama muatan tidak boleh kembar
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('muatans');
    }
};
