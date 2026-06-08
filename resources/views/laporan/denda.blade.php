@extends('layouts.app')

@section('content')

<div class="card">

```
<div class="card-header bg-danger">
    <h3 class="card-title">
        Laporan Denda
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
            LAPORAN DATA DENDA
        </h4>

    </div>

    <hr>

    <div class="row mb-3">

        <div class="col-md-6">

            <table border="0">

                <tr>
                    <td width="140">
                        Periode Laporan
                    </td>
                    <td width="10">:</td>
                    <td>
                        Tahun {{ date('Y') }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Tanggal Cetak
                    </td>
                    <td>:</td>
                    <td>
                        {{ date('d F Y') }}
                    </td>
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

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>No</th>
                <th>Peminjam</th>
                <th>Daftar Buku</th>
                <th>Jumlah Denda</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($denda as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    {{ $item->pengembalian->peminjaman->peminjam->nama ?? '-' }}
                </td>

                <td>

                    <ul class="mb-0">

                        @foreach($item->pengembalian->peminjaman->detail as $detail)

                            <li>
                                {{ $detail->buku->judul ?? '-' }}
                                -
                                {{ $detail->jumlah }} Buku
                            </li>

                        @endforeach

                    </ul>

                </td>

                <td>
                    Rp {{ number_format($item->jumlahdenda,0,',','.') }}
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

</div>
```

</div>

<style>

thead th{
    background:#e9ecef;
    color:#000;
    font-weight:bold;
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

    thead {
        display: table-header-group;
    }

    table {
        width:100%;
        border-collapse:collapse;
    }

    th,
    td {
        border:1px solid #000 !important;
        padding:8px !important;
    }

    th {
        background:#e9ecef !important;
        color:#000 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    body {
        background:#fff !important;
    }

}

</style>

@endsection
