<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjam extends Model
{
    protected $table = 'peminjam';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'jurusan',
        'alamat',
        'telepon'
    ];

    public function peminjaman()
    {
        return $this->hasMany(
            Peminjaman::class,
            'peminjamid'
        );
    }
}