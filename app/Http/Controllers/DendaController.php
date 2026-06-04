<?php

namespace App\Http\Controllers;

use App\Models\Denda;

class DendaController extends Controller
{
    public function index()
    {
        $denda = Denda::with([
            'pengembalian.peminjaman.peminjam',
            'pengembalian.peminjaman.detail.buku'
        ])
        ->latest()
        ->get();

        return view(
            'denda.index',
            compact('denda')
        );
    }

    public function bayar($id)
    {
        Denda::findOrFail($id)->update([
            'status' => 'sudahbayar'
        ]);

        return redirect('/denda')
            ->with(
                'success',
                'Denda berhasil dibayar'
            );
    }
}