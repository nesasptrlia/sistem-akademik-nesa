<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelajaranModel extends Model
{
    protected $table = 't_pelajaran_nesa';
    protected $fillable = [
        'kode_pelajaran',
        'nama_pelajaran',
    ];

}
