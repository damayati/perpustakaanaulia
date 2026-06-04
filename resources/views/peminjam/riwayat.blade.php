@extends('layouts.apppeminjam')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <div class="card-header bg-warning">

            <h3 class="card-title">

                Riwayat Peminjaman

            </h3>

        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="bg-dark text-white">

                    <tr>

                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($riwayat as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td width="90">

                            <img src="{{ asset('coverbuku/' . $item->cover) }}"
                                 width="70">

                        </td>

                        <td>

                            {{ $item->judul }}

                        </td>

                        <td>

                            @if($item->status == 'dipinjam')

                                <span class="badge badge-success">
                                    Dipinjam
                                </span>

                            @else

                                <span class="badge badge-primary">
                                    Dikembalikan
                                </span>

                            @endif

                        </td>

                        <td>

                            {{ $item->tanggalpinjam }}

                        </td>

                        <td>

                            {{ $item->tanggalkembali }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center">

                            Belum ada riwayat

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection