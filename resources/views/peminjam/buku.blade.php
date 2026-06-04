@extends('layouts.apppeminjam')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary">

            <h3 class="card-title">
                Katalog Buku
            </h3>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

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

                    @foreach($buku as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td width="90">

                            @if($item->cover)

                            <img src="{{ asset('coverbuku/' . $item->cover) }}"
                                width="70">

                            @endif

                        </td>

                        <td>{{ $item->judul }}</td>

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

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection