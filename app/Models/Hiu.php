<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hiu extends Model
{
    protected $table = 'hiu';
    protected $fillable = ['tanggal','bulan','tahun', 'jumlah'];
}
