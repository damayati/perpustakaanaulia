<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'peminjamanid',
        'tanggaldikembalikan',
        'terlambat'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(
            Peminjaman::class,
            'peminjamanid'
        );
    }
}