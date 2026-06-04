<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $kategori = DB::table('kategori')
            ->latest()
            ->get();

        return view('kategori.index', compact('kategori'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        DB::table('kategori')->insert([
            'namakategori' => $request->namakategori,
            'deskripsi' => $request->deskripsi,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        DB::table('kategori')
            ->where('id', $id)
            ->update([
                'namakategori' => $request->namakategori,
                'deskripsi' => $request->deskripsi,
                'updated_at' => now()
            ]);

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        DB::table('kategori')
            ->where('id', $id)
            ->delete();

        return redirect('/kategori')
            ->with('success', 'Kategori berhasil dihapus');
    }
}