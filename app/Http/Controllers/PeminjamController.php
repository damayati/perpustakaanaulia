<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PeminjamController extends Controller
{
    public function index()
    {
        $peminjam = Peminjam::all();

        return view('peminjam.index', compact('peminjam'));
    }

    public function store(Request $request)
    {
        Peminjam::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'jurusan' => $request->jurusan,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ]);

        return redirect('/peminjam')
            ->with('success', 'Data peminjam berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $peminjam = Peminjam::findOrFail($id);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'jurusan' => $request->jurusan,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
        ];

        if ($request->password != '') {
            $data['password'] = Hash::make($request->password);
        }

        $peminjam->update($data);

        return redirect('/peminjam')
            ->with('success', 'Data peminjam berhasil diupdate');
    }

    public function destroy($id)
    {
        $peminjam = Peminjam::findOrFail($id);

        $peminjam->delete();

        return redirect('/peminjam')
            ->with('success', 'Data peminjam berhasil dihapus');
    }
}