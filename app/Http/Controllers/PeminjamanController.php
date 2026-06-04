<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Peminjam;
use App\Models\Buku;
use App\Models\DetailPeminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with([
            'peminjam',
            'detail.buku'
        ])->latest()->get();

        $peminjam = Peminjam::all();

        $buku = Buku::all();

        return view(
            'peminjaman.index',
            compact(
                'peminjaman',
                'peminjam',
                'buku'
            )
        );
    }

    public function store(Request $request)
    {
        $peminjaman = Peminjaman::create([
            'peminjamid' => $request->peminjamid,
            'tanggalpinjam' => date('Y-m-d'),
            'tanggalkembali' => date(
                'Y-m-d',
                strtotime('+5 days')
            ),
            'status' => 'dipinjam'
        ]);

        foreach ($request->bukuid as $key => $bukuid) {

            $jumlah = $request->jumlah[$key];

            $buku = Buku::find($bukuid);

            if (!$buku) {
                continue;
            }

            if ($buku->stok < $jumlah) {

                return redirect('/peminjaman')
                    ->with(
                        'error',
                        'Stok buku '.$buku->judul.' tidak cukup'
                    );
            }

            DetailPeminjaman::create([
                'peminjamanid' => $peminjaman->id,
                'bukuid' => $bukuid,
                'jumlah' => $jumlah
            ]);

            $buku->stok -= $jumlah;
            $buku->save();
        }

        return redirect('/peminjaman')
            ->with(
                'success',
                'Peminjaman berhasil ditambahkan'
            );
    }

    public function delete($id)
    {
        $peminjaman = Peminjaman::with('detail')
            ->findOrFail($id);

        foreach ($peminjaman->detail as $detail) {

            $buku = Buku::find($detail->bukuid);

            if ($buku) {

                $buku->stok += $detail->jumlah;

                $buku->save();
            }
        }

        $peminjaman->delete();

        return redirect('/peminjaman')
            ->with(
                'success',
                'Data peminjaman berhasil dihapus'
            );
    }
}
