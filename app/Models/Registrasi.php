<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $fillable = [
        'pangkalan',
        'nama',
        'alamat',
        'anak',
        'total',
        'dewasa',
        'no_hp',
    ];
}
