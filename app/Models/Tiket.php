<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $fillable = [
        'pangkalan',
        'kategori',
        'h_peranak',
        'h_dewasa',
    ];
}
