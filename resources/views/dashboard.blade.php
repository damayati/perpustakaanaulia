@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h1 class="h3">
            Dashboard {{ ucfirst($role) }}
        </h1>
    </div>

    <div class="row">

        {{-- ========================================================= --}}
        {{-- ======================= ADMIN =========================== --}}
        {{-- ========================================================= --}}
        @if($role == 'admin')

            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">

                    <div class="inner">
                        <h3>120</h3>
                        <p>Total Buku</p>
                    </div>

                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">

                    <div class="inner">
                        <h3>50</h3>
                        <p>Total Peminjam</p>
                    </div>

                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">

                    <div class="inner">
                        <h3>30</h3>
                        <p>Total Peminjaman</p>
                    </div>

                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">

                    <div class="inner">
                        <h3>10</h3>
                        <p>Total Denda</p>
                    </div>

                </div>
            </div>

        @endif



        {{-- ========================================================= --}}
        {{-- ====================== PETUGAS ========================== --}}
        {{-- ========================================================= --}}
        @if($role == 'petugas')

            <div class="col-lg-4 col-6">
                <div class="small-box bg-primary">

                    <div class="inner">
                        <h3>120</h3>
                        <p>Data Buku</p>
                    </div>

                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-success">

                    <div class="inner">
                        <h3>30</h3>
                        <p>Peminjaman</p>
                    </div>

                </div>
            </div>

            <div class="col-lg-4 col-6">
                <div class="small-box bg-warning">

                    <div class="inner">
                        <h3>5</h3>
                        <p>Pengembalian</p>
                    </div>

                </div>
            </div>

        @endif

    </div>

</div>

@endsection