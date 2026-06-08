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

        <h2 class="font-weight-bold mb-1">
            SMK NEGERI 1 KARANG BARU
        </h2>

        <h5 class="mb-3">
            SISTEM INFORMASI PERPUSTAKAAN
        </h5>

        <h4 class="font-weight-bold">
            LAPORAN PEMINJAMAN
        </h4>

    </div>

    <hr>

    <div class="row mb-3">

        <div class="col-md-6">

            <table border="0">

                <tr>
                    <td width="150"><b>Periode Laporan</b></td>
                    <td width="10">:</td>
                    <td>Tahun {{ date('Y') }}</td>
                </tr>

                <tr>
                    <td><b>Tanggal Cetak</b></td>
                    <td>:</td>
                    <td>{{ date('d F Y') }}</td>
                </tr>

            </table>

        </div>

    </div>

    <div class="mb-3 no-print">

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

    <br><br>

    <div style="width:300px; float:right; text-align:center;">

        <p>
            Karang Baru,
            {{ date('d F Y') }}
        </p>

        <p>
            Mengetahui,
        </p>

        <br><br><br>

        <p>
            ______________________
        </p>

        <p>
            Admin Perpustakaan
        </p>

    </div>

    <div style="clear:both;"></div>

</div>
```

</div>

<style>

.table thead th{
    background:#1f2d3d !important;
    color:white !important;
    text-align:center;
    vertical-align:middle;
    font-weight:bold;
}

.table tbody td{
    vertical-align:middle;
}

@media print {

    .no-print,
    .card-header,
    .main-sidebar,
    .main-header,
    .content-header,
    .btn {
        display:none !important;
    }

    thead{
        display:table-header-group;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th,
    td{
        border:1px solid #000 !important;
        padding:8px !important;
    }

    .table thead th{
        background:#1f2d3d !important;
        color:white !important;
        -webkit-print-color-adjust:exact;
        print-color-adjust:exact;
    }

}

</style>

@endsection
