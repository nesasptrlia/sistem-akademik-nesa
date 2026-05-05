<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

Class KelasModel extends Model
{
    protected $table = 't_kelas_nesa';
    protected $fillable = [
        'nama_kelas',
        'tahun_ajaran',
    ];
}