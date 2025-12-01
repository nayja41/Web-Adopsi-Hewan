<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $fillable = [
        'nama',
        'jenis',
        'gender',
        'ras',
        'umur',
        'deskripsi',
        'foto',
        'status',
    ];



}