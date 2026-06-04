@extends('layouts.app')

@section('content')

<div class="card">

```
<div class="card-header bg-warning">

    <h3 class="card-title">
        Laporan Peminjaman
    </h3>

</div>

<div class="card-body">

    <div class="text-center mb-4">

        <h3>LAPORAN PEMINJAMAN</h3>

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
                <th>Daftar Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($peminjaman as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    {{ $item->peminjam->nama ?? '-' }}
                </td>

                <td>

                    <ul class="mb-0">

                        @foreach($item->detail as $detail)

                            <li>
                                {{ $detail->buku->judul ?? '-' }}
                                -
                                {{ $detail->jumlah }} Buku
                            </li>

                        @endforeach

                    </ul>

                </td>

                <td>
                    {{ $item->tanggalpinjam }}
                </td>

                <td>
                    {{ $item->tanggalkembali }}
                </td>

                <td>

                    @if($item->status == 'dipinjam')

                        <span class="badge badge-warning">
                            Dipinjam
                        </span>

                    @else

                        <span class="badge badge-success">
                            Dikembalikan
                        </span>

                    @endif

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>
```

</div>

@endsection
