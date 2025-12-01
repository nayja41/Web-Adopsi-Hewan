<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adopsi extends Model
{
    protected $table = 'adopsis'; // sesuaikan jika nama tabel memang 'adopsis'

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'alamat',
        'telepon',
        'hewan_nama',
        'hewan_id',
        'status',
        'nik'
    ];

    // Opsional: tambahkan relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hewan()
    {
        return $this->belongsTo(Hewan::class);
    }

   
}