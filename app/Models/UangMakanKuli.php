<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UangMakanKuli extends Model
{
    use HasFactory;

    protected $table = 'uang_makan_kulis';
    
    protected $fillable = [
        'nama_kuli', // Menggunakan nama langsung, bukan ID
        'tanggal',
        'nominal',
        'keterangan'
    ];

    // Relasi public function kuli() DIHAPUS karena tabel ini sekarang berdiri sendiri
}