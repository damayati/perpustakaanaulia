<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RakController extends Controller
{
    // TAMPIL
    public function index()
    {
        $rak = DB::table('rak')
            ->latest()
            ->get();

        return view('rak.index', compact('rak'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        DB::table('rak')->insert([
            'koderak' => $request->koderak,
            'namarak' => $request->namarak,
            'lokasi' => $request->lokasi,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/rak')
            ->with('success', 'Rak berhasil ditambahkan');
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        DB::table('rak')
            ->where('id', $id)
            ->update([
                'koderak' => $request->koderak,
                'namarak' => $request->namarak,
                'lokasi' => $request->lokasi,
                'updated_at' => now()
            ]);

        return redirect('/rak')
            ->with('success', 'Rak berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        DB::table('rak')
            ->where('id', $id)
            ->delete();

        return redirect('/rak')
            ->with('success', 'Rak berhasil dihapus');
    }
}