<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurusanModel extends Model
{
    protected $table = 't_jurusan_nesa';

    protected $fillable = [
        'nama_jurusan',
    ];
}
