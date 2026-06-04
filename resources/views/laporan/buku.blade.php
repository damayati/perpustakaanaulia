@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-primary">

        <h3 class="card-title">
            Laporan Data Buku
        </h3>

    </div>

    <div class="card-body">

        <div class="text-center mb-4">

            <h3>LAPORAN DATA BUKU</h3>

            <p>SISTEM INFORMASI PERPUSTAKAAN</p>

            <hr>

        </div>

        <div class="mb-3">

            <button onclick="window.print()"
                class="btn btn-danger">

                <i class="fas fa-print"></i>
                Cetak Laporan

            </button>

        </div>

        <table class="table table-bordered table-striped">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Penerbit</th>
                    <th>Rak</th>
                    <th>Stok</th>

                </tr>

            </thead>

            <tbody>

                @foreach($buku as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kodebuku }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->namakategori }}</td>
                    <td>{{ $item->namapenerbit }}</td>
                    <td>{{ $item->namarak }}</td>
                    <td>{{ $item->stok }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection