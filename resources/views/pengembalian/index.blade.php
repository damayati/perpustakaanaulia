@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-success">

        <h3 class="card-title">
            Data Pengembalian Buku
        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <button class="btn btn-success mb-3"
            data-toggle="modal"
            data-target="#modalTambah">

            <i class="fas fa-plus"></i>
            Tambah Pengembalian

        </button>

        <table class="table table-bordered table-striped">

            <thead class="bg-light">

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

                        @foreach($item->peminjaman->detail as $detail)

                            <span class="badge badge-info">

                                {{ $detail->buku->judul ?? '-' }}
                                ({{ $detail->jumlah }})

                            </span>

                            <br>

                        @endforeach

                    </td>

                    <td>

                        {{ $item->tanggaldikembalikan }}

                    </td>

                    <td>

                        @if($item->terlambat > 0)

                            <span class="badge badge-danger">

                                {{ $item->terlambat }}
                                Hari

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

</div>

{{-- MODAL TAMBAH PENGEMBALIAN --}}

<div class="modal fade" id="modalTambah">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="/pengembalian/store" method="POST">

                @csrf

                <div class="modal-header bg-success">

                    <h5 class="modal-title">

                        Tambah Pengembalian

                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Pilih Peminjaman</label>

                        <select
                            name="peminjamanid"
                            class="form-control"
                            required>

                            <option value="">
                                -- Pilih Peminjaman --
                            </option>

                            @foreach($peminjaman as $p)

                            <option value="{{ $p->id }}">

                                ID {{ $p->id }}
                                -
                                {{ $p->peminjam->nama ?? '-' }}

                                @foreach($p->detail as $detail)

                                    |
                                    {{ $detail->buku->judul ?? '-' }}
                                    ({{ $detail->jumlah }})

                                @endforeach

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Tanggal Dikembalikan</label>

                        <input
                            type="date"
                            name="tanggaldikembalikan"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection