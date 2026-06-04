@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-danger">

        <h3 class="card-title">
            Data Denda
        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <table class="table table-bordered table-striped">

            <thead class="bg-light">

                <tr>

                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Jumlah Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>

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

                    <td>

                        @if($item->status == 'belumbayar')

                            <span class="badge badge-danger">
                                Belum Bayar
                            </span>

                        @else

                            <span class="badge badge-success">
                                Sudah Bayar
                            </span>

                        @endif

                    </td>

                    <td>

                        @if($item->status == 'belumbayar')

                            <a href="/denda/bayar/{{ $item->id }}"
                                class="btn btn-success btn-sm">

                                <i class="fas fa-money-bill"></i>
                                Bayar

                            </a>

                        @else

                            <button class="btn btn-secondary btn-sm" disabled>

                                Lunas

                            </button>

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection