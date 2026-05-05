<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruModel extends Model
{
    protected $table = 't_guru_nesa';

    protected $fillable = [
        'nip',
        'nama_guru',
    ];
}