@extends('layouts.apppeminjam')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="font-weight-bold">
                Dashboard Peminjam
            </h2>

            <small class="text-muted">
                Selamat datang di Sistem Informasi Perpustakaan
            </small>

        </div>

    </div>

    {{-- RUNNING TEXT --}}
    <div class="alert alert-primary shadow-sm border-0">

        <marquee behavior="scroll" direction="left">

            📚 Selamat datang {{ $peminjam->nama ?? 'Peminjam' }}
            di Perpustakaan Digital —
            Cari buku favoritmu, pinjam buku,
            lihat riwayat peminjaman,
            dan nikmati layanan perpustakaan modern ✨

        </marquee>

    </div>

    {{-- CARD --}}
    <div class="row">

        {{-- TOTAL BUKU --}}
        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-primary shadow">

                <div class="inner">

                    <h3>{{ $totalBuku }}</h3>

                    <p>Total Buku</p>

                </div>

                <div class="icon">

                    <i class="fas fa-book"></i>

                </div>

            </div>

        </div>

        {{-- DIPINJAM --}}
        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-success shadow">

                <div class="inner">

                    <h3>{{ $dipinjam }}</h3>

                    <p>Sedang Dipinjam</p>

                </div>

                <div class="icon">

                    <i class="fas fa-book-reader"></i>

                </div>

            </div>

        </div>

        {{-- DIKEMBALIKAN --}}
        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-warning shadow">

                <div class="inner">

                    <h3>{{ $dikembalikan }}</h3>

                    <p>Dikembalikan</p>

                </div>

                <div class="icon">

                    <i class="fas fa-undo"></i>

                </div>

            </div>

        </div>

        {{-- DENDA --}}
        <div class="col-lg-3 col-md-6">

            <div class="small-box bg-danger shadow">

                <div class="inner">

                    <h3>
                        Rp {{ number_format($totalDenda) }}
                    </h3>

                    <p>Total Denda</p>

                </div>

                <div class="icon">

                    <i class="fas fa-money-bill-wave"></i>

                </div>

            </div>

        </div>

    </div>

    {{-- MENU CEPAT --}}
    <div class="row">

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-header bg-primary">

                    <h3 class="card-title">

                        <i class="fas fa-bolt"></i>
                        Menu Cepat

                    </h3>

                </div>

                <div class="card-body">

                    <a href="/bukupeminjam"
                        class="btn btn-primary btn-block mb-3">

                        <i class="fas fa-book"></i>
                        Katalog Buku

                    </a>

                    <a href="/bukusaya"
                        class="btn btn-success btn-block mb-3">

                        <i class="fas fa-book-reader"></i>
                        Buku Saya

                    </a>

                    <a href="/riwayatpeminjaman"
                        class="btn btn-warning btn-block mb-3">

                        <i class="fas fa-history"></i>
                        Riwayat Peminjaman

                    </a>

                    <a href="/profilpeminjam"
                        class="btn btn-dark btn-block">

                        <i class="fas fa-user"></i>
                        Profil Saya

                    </a>

                </div>

            </div>

        </div>

        {{-- DATA BUKU --}}
        <div class="col-md-8">

            <div class="card shadow border-0">

                <div class="card-header bg-success">

                    <h3 class="card-title">

                        <i class="fas fa-book"></i>
                        Daftar Buku Terbaru

                    </h3>

                </div>

                <div class="card-body table-responsive">

                    <table class="table table-hover table-bordered">

                        <thead class="bg-dark text-white">

                            <tr>

                                <th>No</th>
                                <th>Cover</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Stok</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($buku as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td width="90">

                                    @if($item->cover)

                                    <img src="{{ asset('coverbuku/' . $item->cover) }}"
                                        width="70"
                                        height="90"
                                        style="object-fit:cover; border-radius:8px;">

                                    @else

                                    <img src="https://via.placeholder.com/70x90"
                                        width="70">

                                    @endif

                                </td>

                                <td>

                                    <b>{{ $item->judul }}</b>

                                </td>

                                <td>{{ $item->penulis }}</td>

                                <td>

                                    @if($item->stok > 0)

                                    <span class="badge badge-success">

                                        Tersedia

                                    </span>

                                    @else

                                    <span class="badge badge-danger">

                                        Habis

                                    </span>

                                    @endif

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="5" class="text-center">

                                    Belum ada data buku

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection