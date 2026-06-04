<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SuratBebasPustakaController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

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
        ->take(8)
        ->get();

    $kategori = DB::table('kategori')->get();

    $rak = DB::table('rak')->get();

    $totalBuku = DB::table('buku')->count();

    $totalKategori = DB::table('kategori')->count();

    $totalPenerbit = DB::table('penerbit')->count();

    $totalPeminjam = DB::table('peminjam')->count();

    return view('welcome', compact(
        'buku',
        'kategori',
        'rak',
        'totalBuku',
        'totalKategori',
        'totalPenerbit',
        'totalPeminjam'
    ));
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/loginpeminjam', [AuthController::class, 'showLoginPeminjam']);

Route::post('/loginpeminjam', [AuthController::class, 'loginPeminjam']);

Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboardadmin', function () {

    $totalBuku = DB::table('buku')->count();

    $totalPeminjam = DB::table('peminjam')->count();

    $totalPeminjaman = DB::table('peminjaman')->count();

    $totalDenda = DB::table('denda')
        ->where('status', 'belumbayar')
        ->count();

    return view('dashboard.admin', compact(
        'totalBuku',
        'totalPeminjam',
        'totalPeminjaman',
        'totalDenda'
    ));
});

Route::get('/dashboardpetugas', [AuthController::class, 'dashboardPetugas']);

Route::get('/dashboardpeminjam', [AuthController::class, 'dashboardPeminjam']);

/*
|--------------------------------------------------------------------------
| MASTER DATA
|--------------------------------------------------------------------------
*/

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku/store', [BukuController::class, 'store']);
Route::post('/buku/update/{id}', [BukuController::class, 'update']);
Route::get('/buku/delete/{id}', [BukuController::class, 'destroy']);

Route::get('/kategori', [KategoriController::class, 'index']);
Route::post('/kategori/store', [KategoriController::class, 'store']);
Route::post('/kategori/update/{id}', [KategoriController::class, 'update']);
Route::get('/kategori/delete/{id}', [KategoriController::class, 'destroy']);

Route::get('/rak', [RakController::class, 'index']);
Route::post('/rak/store', [RakController::class, 'store']);
Route::post('/rak/update/{id}', [RakController::class, 'update']);
Route::get('/rak/delete/{id}', [RakController::class, 'destroy']);

Route::get('/penerbit', [PenerbitController::class, 'index']);
Route::post('/penerbit/store', [PenerbitController::class, 'store']);
Route::put('/penerbit/update/{id}', [PenerbitController::class, 'update']);
Route::get('/penerbit/delete/{id}', [PenerbitController::class, 'destroy']);

Route::get('/peminjam', [PeminjamController::class, 'index']);
Route::post('/peminjam/store', [PeminjamController::class, 'store']);
Route::put('/peminjam/update/{id}', [PeminjamController::class, 'update']);
Route::get('/peminjam/delete/{id}', [PeminjamController::class, 'destroy']);

Route::get('/user', [UserController::class, 'index']);
Route::post('/user/store', [UserController::class, 'store']);
Route::put('/user/update/{id}', [UserController::class, 'update']);
Route::get('/user/delete/{id}', [UserController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| TRANSAKSI
|--------------------------------------------------------------------------
*/

Route::get('/peminjaman', [PeminjamanController::class, 'index']);

Route::post('/peminjaman/store', [PeminjamanController::class, 'store']);

Route::get('/peminjaman/delete/{id}', [PeminjamanController::class, 'delete']);

Route::get('/pengembalian', [PengembalianController::class, 'index']);

Route::post('/pengembalian/store', [PengembalianController::class, 'store']);

Route::get('/denda', [DendaController::class, 'index']);

Route::get('/denda/bayar/{id}', [DendaController::class, 'bayar']);

/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/

Route::prefix('laporan')->group(function () {

    Route::get('/buku', [LaporanController::class, 'buku']);

    Route::get('/peminjaman', [LaporanController::class, 'peminjaman']);

    Route::get('/pengembalian', [LaporanController::class, 'pengembalian']);

    Route::get('/denda', [LaporanController::class, 'denda']);

});

/*
|--------------------------------------------------------------------------
| SURAT BEBAS PUSTAKA
|--------------------------------------------------------------------------
*/

Route::get('/suratbebaspustaka', [SuratBebasPustakaController::class, 'index']);

Route::post('/suratbebaspustaka/store', [SuratBebasPustakaController::class, 'store']);

Route::put('/suratbebaspustaka/update/{id}', [SuratBebasPustakaController::class, 'update']);

Route::get('/suratbebaspustaka/delete/{id}', [SuratBebasPustakaController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| MENU PEMINJAM
|--------------------------------------------------------------------------
*/

Route::get('/katalog', function () {

    $buku = DB::table('buku')->latest()->get();

    return view('peminjam.buku', compact('buku'));

});

Route::get('/bukusaya', function () {

    $bukusaya = DB::table('peminjaman')
        ->join(
            'detail_peminjaman',
            'peminjaman.id',
            '=',
            'detail_peminjaman.peminjamanid'
        )
        ->join(
            'buku',
            'detail_peminjaman.bukuid',
            '=',
            'buku.id'
        )
        ->where(
            'peminjaman.peminjamid',
            Session::get('peminjamid')
        )
        ->where(
            'peminjaman.status',
            'dipinjam'
        )
        ->select(
            'peminjaman.*',
            'detail_peminjaman.jumlah',
            'buku.judul',
            'buku.penulis',
            'buku.cover'
        )
        ->get();

    return view(
        'peminjam.bukusaya',
        compact('bukusaya')
    );

});

Route::get('/riwayatpeminjaman', function () {

    $riwayat = DB::table('peminjaman')
        ->join(
            'detail_peminjaman',
            'peminjaman.id',
            '=',
            'detail_peminjaman.peminjamanid'
        )
        ->join(
            'buku',
            'detail_peminjaman.bukuid',
            '=',
            'buku.id'
        )
        ->where(
            'peminjaman.peminjamid',
            Session::get('peminjamid')
        )
        ->select(
            'peminjaman.*',
            'detail_peminjaman.jumlah',
            'buku.judul',
            'buku.cover'
        )
        ->latest()
        ->get();

    return view(
        'peminjam.riwayat',
        compact('riwayat')
    );

});

Route::get('/profilpeminjam', function () {

    $peminjam = DB::table('peminjam')
        ->where('id', Session::get('peminjamid'))
        ->first();

    return view('peminjam.profil', compact('peminjam'));

});

Route::get('/dendapeminjam', function () {

    $denda = DB::table('denda')
        ->join('pengembalian', 'denda.pengembalianid', '=', 'pengembalian.id')
        ->join('peminjaman', 'pengembalian.peminjamanid', '=', 'peminjaman.id')
        ->join('buku', 'peminjaman.bukuid', '=', 'buku.id')
        ->where('peminjaman.peminjamid', Session::get('peminjamid'))
        ->select(
            'denda.*',
            'buku.judul'
        )
        ->get();

    return view('peminjam.denda', compact('denda'));

});

Route::get('/suratbebaspustaka-peminjam', function () {

    $surat = DB::table('suratbebaspustaka')
        ->where('peminjamid', Session::get('peminjamid'))
        ->latest()
        ->get();

    return view('peminjam.suratbebaspustaka', compact('surat'));

});