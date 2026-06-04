<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'kodebuku',
        'judul',
        'penulis',
        'kategoriid',
        'penerbitid',
        'rakid',
        'tahunterbit',
        'stok',
        'cover',
        'deskripsi'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategoriid');
    }

    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class, 'penerbitid');
    }

    public function rak()
    {
        return $this->belongsTo(Rak::class, 'rakid');
    }

    public function detailPeminjaman()
{
    return $this->hasMany(
        DetailPeminjaman::class,
        'bukuid'
    );
}
}