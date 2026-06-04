<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'peminjamid',
        'tanggalpinjam',
        'tanggalkembali',
        'status'
    ];

    public function peminjam()
    {
        return $this->belongsTo(
            Peminjam::class,
            'peminjamid'
        );
    }

    public function detail()
    {
        return $this->hasMany(
            DetailPeminjaman::class,
            'peminjamanid'
        );
    }
}