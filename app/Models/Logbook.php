<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_selesai' => 'boolean',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembina()
    {
        return $this->belongsTo(Pegawai::class, 'pembina_id');
    }

    public function petugas()
    {
        return $this->belongsTo(Pegawai::class, 'petugas_id');
    }

    public function parent()
    {
        return $this->belongsTo(Logbook::class, 'parent_logbook_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Logbook::class, 'parent_logbook_id');
    }
}