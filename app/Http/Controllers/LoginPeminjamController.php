<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjam;
use Illuminate\Support\Facades\Hash;

class LoginPeminjamController extends Controller
{
    // TAMPIL LOGIN
    public function index()
    {
        return view('loginpeminjam');
    }

    // PROSES LOGIN
    public function login(Request $request)
    {
        $user = Peminjam::where('username', $request->username)->first();

        // CEK USERNAME
        if (!$user) {

            return back()->with('error', 'Username tidak ditemukan');
        }

        // CEK PASSWORD
        if (!Hash::check($request->password, $user->password)) {

            return back()->with('error', 'Password salah');
        }

        // SESSION LOGIN
        session([
            'peminjam_id' => $user->id,
            'peminjam_nama' => $user->nama,
            'login_peminjam' => true
        ]);

        return redirect('/dashboardpeminjam');
    }

    // DASHBOARD
    public function dashboard()
    {
        return view('dashboardpeminjam');
    }

    // LOGOUT
    public function logout()
    {
        session()->flush();

        return redirect('/loginpeminjam');
    }
}