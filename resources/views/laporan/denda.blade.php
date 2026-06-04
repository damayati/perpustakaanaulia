@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-danger">

        <h3 class="card-title">
            Laporan Denda
        </h3>

    </div>

    <div class="card-body">

        <div class="text-center mb-4">

            <h3>LAPORAN DENDA</h3>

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
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Jumlah Denda</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @foreach($denda as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->namapeminjam }}</td>
                    <td>{{ $item->judul }}</td>

                    <td>
                        Rp {{ number_format($item->jumlahdenda) }}
                    </td>

                    <td>{{ $item->status }}</td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection