<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LOGIN ADMIN & PETUGAS
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $user = DB::table('user')
            ->where('username', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            Session::put('login', true);
            Session::put('id', $user->id);
            Session::put('nama', $user->nama);
            Session::put('role', $user->role);

            // ADMIN
            if ($user->role == 'admin') {
                return redirect('/dashboardadmin');
            }

            // PETUGAS
            if ($user->role == 'petugas') {
                return redirect('/dashboardpetugas');
            }
        }

        return back()->with('error', 'Username atau Password salah');
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PETUGAS
    |--------------------------------------------------------------------------
    */

    public function dashboardPetugas()
    {
        // CEK LOGIN
        if (!Session::get('login')) {
            return redirect('/login');
        }

        // TOTAL DATA
        $totalBuku = DB::table('buku')->count();

        $totalPeminjam = DB::table('peminjam')->count();

        $totalPeminjaman = DB::table('peminjaman')->count();

        $totalPengembalian = DB::table('pengembalian')->count();

        $totalDenda = DB::table('denda')->sum('jumlahdenda');

        // PEMINJAMAN AKTIF
        $dipinjam = DB::table('peminjaman')
            ->where('status', 'dipinjam')
            ->count();

        // SUDAH KEMBALI
        $dikembalikan = DB::table('peminjaman')
            ->where('status', 'dikembalikan')
            ->count();

        // BUKU TERBARU
        $bukuTerbaru = DB::table('buku')
            ->latest()
            ->limit(5)
            ->get();

        // PEMINJAMAN TERBARU
        $peminjamanTerbaru = \App\Models\Peminjaman::with([
            'peminjam',
            'detail.buku'
        ])
        ->latest()
        ->limit(5)
        ->get();

        return view('dashboard.petugas', compact(
            'totalBuku',
            'totalPeminjam',
            'totalPeminjaman',
            'totalPengembalian',
            'totalDenda',
            'dipinjam',
            'dikembalikan',
            'bukuTerbaru',
            'peminjamanTerbaru'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN PEMINJAM
    |--------------------------------------------------------------------------
    */

    public function showLoginPeminjam()
    {
        return view('auth.loginpeminjam');
    }

    public function loginPeminjam(Request $request)
    {
        $peminjam = DB::table('peminjam')
            ->where('username', $request->username)
            ->first();

        if ($peminjam && Hash::check($request->password, $peminjam->password)) {

            Session::put('loginpeminjam', true);
            Session::put('peminjamid', $peminjam->id);
            Session::put('peminjamnama', $peminjam->nama);

            return redirect('/dashboardpeminjam');
        }

        return back()->with('error', 'Username atau Password salah');
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PEMINJAM
    |--------------------------------------------------------------------------
    */

    public function dashboardPeminjam()
    {
        // CEK LOGIN
        if (!Session::get('loginpeminjam')) {
            return redirect('/loginpeminjam');
        }

        // DATA PEMINJAM LOGIN
        $peminjam = DB::table('peminjam')
            ->where('id', Session::get('peminjamid'))
            ->first();

        // TOTAL BUKU
        $totalBuku = DB::table('buku')->count();

        // TOTAL DIPINJAM
        $dipinjam = DB::table('peminjaman')
            ->where('status', 'dipinjam')
            ->count();

        // TOTAL DIKEMBALIKAN
        $dikembalikan = DB::table('peminjaman')
            ->where('status', 'dikembalikan')
            ->count();

        // TOTAL DENDA
        $totalDenda = DB::table('denda')
            ->sum('jumlahdenda');

        // DATA BUKU
        $buku = DB::table('buku')->latest()->get();

        return view('dashboard.peminjam', compact(
            'peminjam',
            'totalBuku',
            'dipinjam',
            'dikembalikan',
            'totalDenda',
            'buku'
        ));
    }

     /*
    |--------------------------------------------------------------------------
    | BUKU SAYA
    |--------------------------------------------------------------------------
    */

    public function bukuSaya()
    {
        $peminjam = DB::table('peminjam')
            ->where('id', Session::get('peminjamid'))
            ->first();

        $bukusaya = DB::table('peminjaman')
            ->join('buku', 'peminjaman.bukuid', '=', 'buku.id')
            ->where('peminjaman.peminjamid', Session::get('peminjamid'))
            ->where('peminjaman.status', 'dipinjam')
            ->select(
                'peminjaman.*',
                'buku.judul',
                'buku.penulis',
                'buku.cover'
            )
            ->get();

        return view('peminjam.bukusaya', compact(
            'bukusaya',
            'peminjam'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function riwayatPeminjaman()
    {
        $riwayat = DB::table('peminjaman')
            ->join('buku', 'peminjaman.bukuid', '=', 'buku.id')
            ->where('peminjaman.peminjamid', Session::get('peminjamid'))
            ->select(
                'peminjaman.*',
                'buku.judul',
                'buku.penulis',
                'buku.cover'
            )
            ->latest()
            ->get();

        return view('peminjam.riwayat', compact(
            'riwayat'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PROFIL PEMINJAM
    |--------------------------------------------------------------------------
    */

    public function profilPeminjam()
    {
        $peminjam = DB::table('peminjam')
            ->where('id', Session::get('peminjamid'))
            ->first();

        return view('peminjam.profil', compact(
            'peminjam'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout()
    {
        Session::flush();

        return redirect('/login');
    }
}
