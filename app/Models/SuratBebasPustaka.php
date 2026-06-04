<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratBebasPustaka extends Model
{
    protected $table = 'suratbebaspustaka';

    protected $fillable = [
        'peminjamid',
        'tanggalsurat',
        'status',
        'keterangan'
    ];
}