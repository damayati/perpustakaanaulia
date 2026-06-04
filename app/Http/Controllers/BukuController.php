<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    // TAMPIL
    public function index()
    {
        $buku = DB::table('buku')
            ->join('kategori', 'buku.kategoriid', '=', 'kategori.id')
            ->join('penerbit', 'buku.penerbitid', '=', 'penerbit.id')
            ->join('rak', 'buku.rakid', '=', 'rak.id')
            ->select(
                'buku.*',
                'kategori.namakategori',
                'penerbit.namapenerbit',
                'rak.namarak'
            )
            ->latest()
            ->get();

        $kategori = DB::table('kategori')->get();
        $penerbit = DB::table('penerbit')->get();
        $rak = DB::table('rak')->get();

        return view('buku.index', compact(
            'buku',
            'kategori',
            'penerbit',
            'rak'
        ));
    }

    // STORE
    public function store(Request $request)
    {
        $namaCover = null;

        if ($request->hasFile('cover')) {

            $file = $request->file('cover');

            $namaCover = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('coverbuku'), $namaCover);
        }

        DB::table('buku')->insert([
            'kodebuku' => $request->kodebuku,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kategoriid' => $request->kategoriid,
            'penerbitid' => $request->penerbitid,
            'rakid' => $request->rakid,
            'tahunterbit' => $request->tahunterbit,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'cover' => $namaCover,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/buku')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $data = [
            'kodebuku' => $request->kodebuku,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kategoriid' => $request->kategoriid,
            'penerbitid' => $request->penerbitid,
            'rakid' => $request->rakid,
            'tahunterbit' => $request->tahunterbit,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'updated_at' => now(),
        ];

        if ($request->hasFile('cover')) {

            $file = $request->file('cover');

            $namaCover = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('coverbuku'), $namaCover);

            $data['cover'] = $namaCover;
        }

        DB::table('buku')
            ->where('id', $id)
            ->update($data);

        return redirect('/buku')
            ->with('success', 'Buku berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        DB::table('buku')
            ->where('id', $id)
            ->delete();

        return redirect('/buku')
            ->with('success', 'Buku berhasil dihapus');
    }
}