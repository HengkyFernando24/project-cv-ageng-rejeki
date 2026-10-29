<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GajiKuli extends Model
{
    use HasFactory;
    protected $fillable = ['nama_kuli', 'tanggal', 'keterangan', 'tonase', 'tarif', 'total', 'bon'];
}
