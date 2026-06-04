<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class WelcomeController extends Controller
{
    public function index()
    {
        $buku = DB::table('buku')
            ->join('kategori', 'buku.kategoriid', '=', 'kategori.id')
            ->join('penerbit', 'buku.penerbitid', '=', 'penerbit.id')
            ->select(
                'buku.*',
                'kategori.namakategori',
                'penerbit.namapenerbit'
            )
            ->latest()
            ->get();

        $kategori = DB::table('kategori')->get();

        $totalBuku = DB::table('buku')->count();

        $totalKategori = DB::table('kategori')->count();

        $totalPenerbit = DB::table('penerbit')->count();

        $totalPeminjam = DB::table('peminjam')->count();

        return view('welcome', compact(
            'buku',
            'kategori',
            'totalBuku',
            'totalKategori',
            'totalPenerbit',
            'totalPeminjam'
        ));
    }
}