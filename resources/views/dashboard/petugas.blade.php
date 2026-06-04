@extends('layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h2 class="font-weight-bold mb-1">
                    Dashboard Petugas
                </h2>

                <small class="text-muted">
                    Sistem Informasi Perpustakaan
                </small>

            </div>

            <a href="/logout" class="btn btn-danger">

                <i class="fas fa-sign-out-alt"></i>
                Logout

            </a>

        </div>

        {{-- RUNNING TEXT --}}
        <div class="alert alert-primary shadow-sm rounded-lg border-0">

            <marquee behavior="scroll" direction="left">

                📚 Selamat datang Petugas —
                Kelola data buku, peminjaman,
                pengembalian, dan denda perpustakaan dengan mudah.

            </marquee>

        </div>

    </div>

</section>

<section class="content">

    <div class="container-fluid">

        {{-- CARD --}}
        <div class="row">

            {{-- BUKU --}}
            <div class="col-lg-3 col-md-6">

                <a href="/buku" style="text-decoration:none;">

                    <div class="small-box bg-primary shadow">

                        <div class="inner">

                            <h3>{{ $totalBuku ?? 0 }}</h3>

                            <p>Data Buku</p>

                        </div>

                        <div class="icon">

                            <i class="fas fa-book"></i>

                        </div>

                    </div>

                </a>

            </div>

            {{-- PEMINJAMAN --}}
            <div class="col-lg-3 col-md-6">

                <a href="/peminjaman" style="text-decoration:none;">

                    <div class="small-box bg-success shadow">

                        <div class="inner">

                            <h3>{{ $totalPeminjaman ?? 0 }}</h3>

                            <p>Peminjaman</p>

                        </div>

                        <div class="icon">

                            <i class="fas fa-book-reader"></i>

                        </div>

                    </div>

                </a>

            </div>

            {{-- PENGEMBALIAN --}}
            <div class="col-lg-3 col-md-6">

                <a href="/pengembalian" style="text-decoration:none;">

                    <div class="small-box bg-warning shadow">

                        <div class="inner">

                            <h3>{{ $totalPengembalian ?? 0 }}</h3>

                            <p>Pengembalian</p>

                        </div>

                        <div class="icon">

                            <i class="fas fa-undo"></i>

                        </div>

                    </div>

                </a>

            </div>

            {{-- DENDA --}}
            <div class="col-lg-3 col-md-6">

                <a href="/denda" style="text-decoration:none;">

                    <div class="small-box bg-danger shadow">

                        <div class="inner">

                            <h3>{{ $totalDenda ?? 0 }}</h3>

                            <p>Denda</p>

                        </div>

                        <div class="icon">

                            <i class="fas fa-money-bill-wave"></i>

                        </div>

                    </div>

                </a>

            </div>

        </div>

        {{-- INFO --}}
        <div class="row">

            <div class="col-md-8">

                <div class="card shadow">

                    <div class="card-header bg-success">

                        <h3 class="card-title">

                            <i class="fas fa-info-circle"></i>
                            Informasi Petugas

                        </h3>

                    </div>

                    <div class="card-body">

                        <ul>

                            <li>Mengelola data buku perpustakaan</li>

                            <li>Mengelola transaksi peminjaman</li>

                            <li>Mengelola pengembalian buku</li>

                            <li>Mengelola denda keterlambatan</li>

                            <li>Melihat laporan perpustakaan</li>

                        </ul>

                    </div>

                </div>

            </div>

            {{-- QUICK MENU --}}
            <div class="col-md-4">

                <div class="card shadow">

                    <div class="card-header bg-primary">

                        <h3 class="card-title">

                            Quick Menu

                        </h3>

                    </div>

                    <div class="card-body">

                        <a href="/buku"
                            class="btn btn-primary btn-block mb-2">

                            <i class="fas fa-book"></i>
                            Kelola Buku

                        </a>

                        <a href="/peminjaman"
                            class="btn btn-success btn-block mb-2">

                            <i class="fas fa-book-reader"></i>
                            Data Peminjaman

                        </a>

                        <a href="/pengembalian"
                            class="btn btn-warning btn-block mb-2">

                            <i class="fas fa-undo"></i>
                            Pengembalian

                        </a>

                        <a href="/laporan/buku"
                            class="btn btn-dark btn-block">

                            <i class="fas fa-file"></i>
                            Cetak Laporan

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection