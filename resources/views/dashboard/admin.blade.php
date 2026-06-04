@extends('layouts.app')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-3">

    <div>

        <h2 class="mb-1">
            Dashboard Admin
        </h2>

        <small class="text-muted">
            Sistem Informasi Perpustakaan
        </small>

    </div>

</div>

{{-- WELCOME --}}
<div class="alert alert-primary">

    <h5 class="mb-1">

        Selamat Datang,
        {{ Session::get('nama') }}

    </h5>

    <span>
        Anda login sebagai ADMIN
    </span>

</div>

{{-- CARD --}}
<div class="row">

    {{-- DATA BUKU --}}
    <div class="col-lg-3 col-6">

        <a href="/buku">

            <div class="small-box bg-info">

                <div class="inner">

                  <h3>{{ $totalBuku }}</h3>

                    <p>Data Buku</p>

                </div>

                <div class="icon">

                    <i class="fas fa-book"></i>

                </div>

            </div>

        </a>

    </div>

    {{-- PEMINJAM --}}
    <div class="col-lg-3 col-6">

        <a href="/peminjam">

            <div class="small-box bg-success">

                <div class="inner">

                   <h3>{{ $totalPeminjam }}</h3>

                    <p>Data Peminjam</p>

                </div>

                <div class="icon">

                    <i class="fas fa-users"></i>

                </div>

            </div>

        </a>

    </div>

    {{-- PEMINJAMAN --}}
    <div class="col-lg-3 col-6">

        <a href="/peminjaman">

            <div class="small-box bg-warning">

                <div class="inner">

                <h3>{{ $totalPeminjaman }}</h3>

                    <p>Peminjaman</p>

                </div>

                <div class="icon">

                    <i class="fas fa-book-reader"></i>

                </div>

            </div>

        </a>

    </div>

    {{-- DENDA --}}
    <div class="col-lg-3 col-6">

        <a href="/denda">

            <div class="small-box bg-danger">

                <div class="inner">

                    <h3>{{ $totalDenda }}</h3>

                    <p>Denda</p>

                </div>

                <div class="icon">

                    <i class="fas fa-money-bill-wave"></i>

                </div>

            </div>

        </a>

    </div>

</div>

{{-- MENU CEPAT --}}
<div class="row mt-2">

    <div class="col-md-6">

        <div class="card">

            <div class="card-header bg-primary">

                <h3 class="card-title">

                    Menu Laporan

                </h3>

            </div>

            <div class="card-body">

                <a href="/laporan/buku"
                    class="btn btn-outline-primary mb-2 btn-block">

                    <i class="fas fa-book"></i>
                    Laporan Buku

                </a>

                <a href="/laporan/peminjaman"
                    class="btn btn-outline-success mb-2 btn-block">

                    <i class="fas fa-book-reader"></i>
                    Laporan Peminjaman

                </a>

                <a href="/laporan/pengembalian"
                    class="btn btn-outline-warning mb-2 btn-block">

                    <i class="fas fa-undo"></i>
                    Laporan Pengembalian

                </a>

                <a href="/laporan/denda"
                    class="btn btn-outline-danger btn-block">

                    <i class="fas fa-money-bill-wave"></i>
                    Laporan Denda

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card">

            <div class="card-header bg-success">

                <h3 class="card-title">

                    Informasi Sistem

                </h3>

            </div>

            <div class="card-body">

                <p>
                    Dashboard admin digunakan untuk mengelola:
                </p>

                <ul>

                    <li>Data Buku</li>

                    <li>Data Peminjam</li>

                    <li>Transaksi Peminjaman</li>

                    <li>Pengembalian Buku</li>

                    <li>Laporan Perpustakaan</li>

                    <li>Data Denda</li>

                </ul>

            </div>

        </div>

    </div>

</div>

@endsection