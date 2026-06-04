@extends('layouts.app')

@section('content')

<div class="card">

```
<div class="card-header bg-success">

    <h3 class="card-title">
        Laporan Pengembalian
    </h3>

</div>

<div class="card-body">

    <div class="text-center mb-4">

        <h3>LAPORAN PENGEMBALIAN</h3>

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
                <th>Tanggal Dikembalikan</th>
                <th>Terlambat</th>

            </tr>

        </thead>

        <tbody>

            @foreach($pengembalian as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    {{ $item->peminjaman->peminjam->nama ?? '-' }}
                </td>

                <td>

                    <ul class="mb-0">

                        @foreach($item->peminjaman->detail as $detail)

                            <li>
                                {{ $detail->buku->judul ?? '-' }}
                                -
                                {{ $detail->jumlah }} Buku
                            </li>

                        @endforeach

                    </ul>

                </td>

                <td>
                    {{ $item->tanggaldikembalikan }}
                </td>

                <td>

                    @if($item->terlambat > 0)

                        <span class="badge badge-danger">
                            {{ $item->terlambat }} Hari
                        </span>

                    @else

                        <span class="badge badge-success">
                            Tepat Waktu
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
