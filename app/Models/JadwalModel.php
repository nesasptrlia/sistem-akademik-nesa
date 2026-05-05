<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalModel extends Model
{
    protected $table = 't_jadwal_nesa';

    protected $fillable = [
        'kelas_id',
        'guru_id',
        'pelajaran_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    public function kelas()
    {
        return $this->belongsTo(KelasModel::class, 'kelas_id');
    }

    public function guru()
    {
        return $this->belongsTo(GuruModel::class, 'guru_id');
    }

    public function pelajaran()
    {
        return $this->belongsTo(PelajaranModel::class, 'pelajaran_id');
    }
}