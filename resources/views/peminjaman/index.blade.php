@extends('layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid">
        <h1>Data Peminjaman</h1>
    </div>
</section>

<section class="content">

<div class="container-fluid">

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card">

    <div class="card-header bg-primary">
        Tambah Peminjaman Multi Buku
    </div>

    <div class="card-body">

        <form action="/peminjaman/store" method="POST">

            @csrf

            <div class="form-group">

                <label>Peminjam</label>

                <select
                    name="peminjamid"
                    class="form-control"
                    required>

                    <option value="">
                        -- Pilih Peminjam --
                    </option>

                    @foreach($peminjam as $p)

                        <option value="{{ $p->id }}">
                            {{ $p->nama }}
                        </option>

                    @endforeach

                </select>

            </div>

            <hr>

            <h5>Daftar Buku</h5>

            <div id="daftar-buku">

                <div class="row mb-2 buku-item">

                    <div class="col-md-8">

                        <select
                            name="bukuid[]"
                            class="form-control"
                            required>

                            <option value="">
                                -- Pilih Buku --
                            </option>

                            @foreach($buku as $b)

                                <option value="{{ $b->id }}">
                                    {{ $b->judul }}
                                    (stok : {{ $b->stok }})
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3">

                        <input
                            type="number"
                            name="jumlah[]"
                            class="form-control"
                            min="1"
                            value="1"
                            required>

                    </div>

                    <div class="col-md-1">

                        <button
                            type="button"
                            class="btn btn-danger hapus-buku">

                            X

                        </button>

                    </div>

                </div>

            </div>

            <button
                type="button"
                id="tambah-buku"
                class="btn btn-success mb-3">

                + Tambah Buku

            </button>

            <br>

            <button
                type="submit"
                class="btn btn-primary">

                Simpan Peminjaman

            </button>

        </form>

    </div>

</div>

<div class="card">

    <div class="card-header bg-success">
        Data Peminjaman
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Daftar Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($peminjaman as $p)

                <tr>

                    <td>
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $p->peminjam->nama }}
                    </td>

                    <td>

                        <ul>

                        @foreach($p->detail as $d)

                            <li>

                                {{ $d->buku->judul }}

                                -

                                {{ $d->jumlah }}

                                Buku

                            </li>

                        @endforeach

                        </ul>

                    </td>

                    <td>
                        {{ $p->tanggalpinjam }}
                    </td>

                    <td>
                        {{ $p->tanggalkembali }}
                    </td>

                    <td>
                        {{ $p->status }}
                    </td>

                    <td>

                        <a
                            href="/peminjaman/delete/{{ $p->id }}"
                            class="btn btn-danger btn-sm">

                            Hapus

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


</div>

</section>

<script>

document
.getElementById('tambah-buku')
.addEventListener('click', function(){

    let html = `
    <div class="row mb-2 buku-item">

        <div class="col-md-8">

            <select
                name="bukuid[]"
                class="form-control"
                required>

                <option value="">
                    -- Pilih Buku --
                </option>

                @foreach($buku as $b)

                <option value="{{ $b->id }}">
                    {{ $b->judul }}
                    (stok : {{ $b->stok }})
                </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-3">

            <input
                type="number"
                name="jumlah[]"
                class="form-control"
                value="1"
                min="1"
                required>

        </div>

        <div class="col-md-1">

            <button
                type="button"
                class="btn btn-danger hapus-buku">

                X

            </button>

        </div>

    </div>
    `;

    document
    .getElementById('daftar-buku')
    .insertAdjacentHTML(
        'beforeend',
        html
    );

});

document.addEventListener('click', function(e){

    if(e.target.classList.contains('hapus-buku')){

        e.target
        .closest('.buku-item')
        .remove();

    }

});

</script>

@endsection
