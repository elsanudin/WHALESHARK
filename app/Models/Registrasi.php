<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrasi extends Model
{
    protected $primaryKey = 'registrasi_id';

    protected $fillable = [
    'tiket_id',
    'pangkalan',
    'nama',
    'alamat',
    'anak',
    'dewasa',
    'jumlah_pengunjung',
    'total',
    'no_hp'
    ];

    public function tiket()
    {
        return $this->belongsTo(Tiket::class);
    }
}
