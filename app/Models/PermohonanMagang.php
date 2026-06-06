<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermohonanMagang extends Model
{
    protected $table = 'permohonan_magangs';
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];
}
