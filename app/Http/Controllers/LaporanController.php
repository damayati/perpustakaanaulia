<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;

class LaporanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LAPORAN BUKU
    |--------------------------------------------------------------------------
    */

    public function buku()
    {
        $buku = Buku::join('kategori', 'buku.kategoriid', '=', 'kategori.id')
            ->join('penerbit', 'buku.penerbitid', '=', 'penerbit.id')
            ->join('rak', 'buku.rakid', '=', 'rak.id')
            ->select(
                'buku.*',
                'kategori.namakategori',
                'penerbit.namapenerbit',
                'rak.namarak'
            )
            ->get();

        return view('laporan.buku', compact('buku'));
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function peminjaman()
    {
        $peminjaman = Peminjaman::with([
            'peminjam',
            'detail.buku'
        ])->get();

        return view(
            'laporan.peminjaman',
            compact('peminjaman')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    public function pengembalian()
    {
        $pengembalian = Pengembalian::with([
            'peminjaman.peminjam',
            'peminjaman.detail.buku'
        ])->get();

        return view(
            'laporan.pengembalian',
            compact('pengembalian')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN DENDA
    |--------------------------------------------------------------------------
    */

    public function denda()
    {
        $denda = Denda::with([
            'pengembalian.peminjaman.peminjam',
            'pengembalian.peminjaman.detail.buku'
        ])->get();

        return view(
            'laporan.denda',
            compact('denda')
        );
    }
}