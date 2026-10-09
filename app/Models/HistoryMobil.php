<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoryMobil extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal', 'nama_sopir', 'nopol', 'asal', 'tujuan', 
        'muatan', 'tonase', 'sumber_uang_jalan', 'ongkos', 
        'uang_jalan', 'pendapatan', 'keterangan'
    ];
}