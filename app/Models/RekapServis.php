<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapServis extends Model
{
    use HasFactory;

    protected $table = 'rekap_servis';
    protected $fillable = [
        'nopol', 'tanggal', 'nama_supir', 'deskripsi', 'kategori', 'harga_barang', 'tarif_jasa', 'total'
    ];
}