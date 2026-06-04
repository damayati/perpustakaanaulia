<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbit = Penerbit::all();

        return view('penerbit.index', compact('penerbit'));
    }

    public function store(Request $request)
    {
        Penerbit::create([
            'namapenerbit' => $request->namapenerbit,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return redirect('/penerbit')
            ->with('success', 'Data penerbit berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $penerbit = Penerbit::findOrFail($id);

        $penerbit->update([
            'namapenerbit' => $request->namapenerbit,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return redirect('/penerbit')
            ->with('success', 'Data penerbit berhasil diupdate');
    }

    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);

        $penerbit->delete();

        return redirect('/penerbit')
            ->with('success', 'Data penerbit berhasil dihapus');
    }
}