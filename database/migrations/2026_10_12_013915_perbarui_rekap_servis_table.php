<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('rekap_servis', 'nama_supir') && ! Schema::hasColumn('rekap_servis', 'nama_sopir')) {
            Schema::table('rekap_servis', function (Blueprint $table) {
                $table->renameColumn('nama_supir', 'nama_sopir');
            });
        }

        if (! Schema::hasColumn('rekap_servis', 'keterangan')) {
            Schema::table('rekap_servis', function (Blueprint $table) {
                $table->string('keterangan', 255)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('rekap_servis', 'keterangan')) {
            Schema::table('rekap_servis', function (Blueprint $table) {
                $table->dropColumn('keterangan');
            });
        }

        if (Schema::hasColumn('rekap_servis', 'nama_sopir') && ! Schema::hasColumn('rekap_servis', 'nama_supir')) {
            Schema::table('rekap_servis', function (Blueprint $table) {
                $table->renameColumn('nama_sopir', 'nama_supir');
            });
        }
    }
};