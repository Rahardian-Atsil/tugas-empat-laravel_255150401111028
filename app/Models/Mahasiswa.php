<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'data_mahasiswa';

protected $fillable = [
    'ID',
    'NAMA',
    'NIM',
    'JURUSAN'
];

public $timestamps = false;
}
//Mohammad Rahardian Atsil Qushoyyi
//255150401111028