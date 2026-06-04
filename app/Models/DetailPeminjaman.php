<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'peminjamanid',
        'bukuid',
        'jumlah'
    ];

    public function buku()
    {
        return $this->belongsTo(
            Buku::class,
            'bukuid'
        );
    }

    public function peminjaman()
    {
        return $this->belongsTo(
            Peminjaman::class,
            'peminjamanid'
        );
    }
}