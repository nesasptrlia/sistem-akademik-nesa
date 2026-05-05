<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KurikulumModel extends Model
{
    protected $table = 't_kurikulum_nesa';

    protected $fillable = [
        'nama_kurikulum',
        'tahun_ajaran',
    ];
}