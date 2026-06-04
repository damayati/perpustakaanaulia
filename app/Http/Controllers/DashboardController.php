<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Models\Alat;

class DashboardController extends Controller
{
    public function index()
    {
        // CEK LOGIN
        if (!Session::get('login')) {
            return redirect('/login');
        }

        // DATA DASHBOARD
        $totalAlat = Alat::count();

        $dipinjam = 0;

        $dikembalikan = 0;

        $totalDenda = 0;

        $alat = Alat::latest()->get();

        // TAMPILKAN DASHBOARD
        return view('dashboardpeminjam', compact(
            'totalAlat',
            'dipinjam',
            'dikembalikan',
            'totalDenda',
            'alat'
        ));
    }
}