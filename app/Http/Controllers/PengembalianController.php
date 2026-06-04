<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Denda;
use App\Models\Buku;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with([
            'peminjam',
            'detail.buku'
        ])
        ->where('status', 'dipinjam')
        ->get();

        $pengembalian = Pengembalian::with([
            'peminjaman.peminjam',
            'peminjaman.detail.buku'
        ])
        ->latest()
        ->get();

        return view(
            'pengembalian.index',
            compact(
                'peminjaman',
                'pengembalian'
            )
        );
    }

    public function store(Request $request)
    {
        $pinjam = Peminjaman::with('detail')
            ->findOrFail($request->peminjamanid);

        $tanggalKembali =
            Carbon::parse($pinjam->tanggalkembali);

        $tanggalDikembalikan =
            Carbon::parse(
                $request->tanggaldikembalikan
            );

        $terlambat = 0;

        if (
            $tanggalDikembalikan->gt(
                $tanggalKembali
            )
        ) {
            $terlambat =
                $tanggalKembali->diffInDays(
                    $tanggalDikembalikan
                );
        }

        $pengembalian =
            Pengembalian::create([
                'peminjamanid' =>
                    $request->peminjamanid,

                'tanggaldikembalikan' =>
                    $request->tanggaldikembalikan,

                'terlambat' =>
                    $terlambat
            ]);

        $pinjam->update([
            'status' => 'dikembalikan'
        ]);

        foreach ($pinjam->detail as $detail) {

            $buku =
                Buku::find($detail->bukuid);

            if ($buku) {

                $buku->stok +=
                    $detail->jumlah;

                $buku->save();
            }
        }

        if ($terlambat > 0) {

            Denda::create([
            'pengembalianid' => $pengembalian->id,
            'jumlahdenda' => $terlambat * 5000,
            'status' => 'belumbayar'
        ]);
           
        }

        return redirect('/pengembalian')
            ->with(
                'success',
                'Pengembalian berhasil'
            );
    }
}