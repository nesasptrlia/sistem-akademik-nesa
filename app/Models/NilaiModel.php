<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiModel extends Model
{
    protected $table = 't_nilai_nesa';

    protected $fillable = [
        'siswa_id',
        'pelajaran_id',
        'nilai',
    ];

    public function siswa()
    {
        return $this->belongsTo(SiswaModel::class, 'siswa_id');
    }

    public function pelajaran()
    {
        return $this->belongsTo(PelajaranModel::class, 'pelajaran_id');
    }
}