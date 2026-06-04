<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'denda';

    protected $fillable = [
        'pengembalianid',
        'jumlahdenda',
        'status'
    ];

    public function pengembalian()
    {
        return $this->belongsTo(
            Pengembalian::class,
            'pengembalianid'
        );
    }
}