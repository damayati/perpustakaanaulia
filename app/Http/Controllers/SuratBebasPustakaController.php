<?php

namespace App\Http\Controllers;

use App\Models\SuratBebasPustaka;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class SuratBebasPustakaController extends Controller
{
    public function index()
    {
        $surat = SuratBebasPustaka::join(
                'peminjam',
                'suratbebaspustaka.peminjamid',
                '=',
                'peminjam.id'
            )
            ->select(
                'suratbebaspustaka.*',
                'peminjam.nama'
            )
            ->latest()
            ->get();

        $peminjam = Peminjam::all();

        return view('suratbebaspustaka.index', compact(
            'surat',
            'peminjam'
        ));
    }

    public function store(Request $request)
    {
        SuratBebasPustaka::create([
            'peminjamid' => $request->peminjamid,
            'tanggalsurat' => $request->tanggalsurat,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/suratbebaspustaka')
            ->with('success', 'Surat berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        SuratBebasPustaka::where('id', $id)->update([
            'peminjamid' => $request->peminjamid,
            'tanggalsurat' => $request->tanggalsurat,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/suratbebaspustaka')
            ->with('success', 'Surat berhasil diupdate');
    }

    public function destroy($id)
    {
        SuratBebasPustaka::where('id', $id)->delete();

        return redirect('/suratbebaspustaka')
            ->with('success', 'Surat berhasil dihapus');
    }
}