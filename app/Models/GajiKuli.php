<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GajiKuli extends Model
{
    use HasFactory;

    protected $fillable = ['tanggal', 'pekerjaan', 'tonase', 'tarif', 'total', 'keterangan'];

    protected $casts = [
        'tanggal' => 'date:Y-m-d',
    ];
}