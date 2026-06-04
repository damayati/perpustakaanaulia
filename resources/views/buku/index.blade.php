@extends('layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">

            <h1>
                <i class="fas fa-book"></i>
                Data Buku
            </h1>

            <button class="btn btn-primary"
                data-toggle="modal"
                data-target="#modalTambah">

                <i class="fas fa-plus"></i>
                Tambah Buku

            </button>

        </div>

    </div>

</section>

<section class="content">

    <div class="container-fluid">

        @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

        @endif

        <div class="card shadow">

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="bg-primary text-white">

                        <tr>

                            <th>No</th>
                            <th>Cover</th>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
                            <th>Stok</th>
                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($buku as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td width="90">

                                @if($item->cover)

                               <img src="{{ asset('coverbuku/' . $item->cover) }}"
                                    width="70"
                                    height="90"
                                    style="object-fit:cover; border-radius:8px;">

                                @else

                                <img src="https://via.placeholder.com/70x90?text=Buku"
                                    width="70">

                                @endif

                            </td>

                            <td>{{ $item->kodebuku }}</td>

                            <td>

                                <b>{{ $item->judul }}</b>

                                <br>

                                <small class="text-muted">

                                    {{ Str::limit($item->deskripsi, 50) }}

                                </small>

                            </td>

                            <td>{{ $item->penulis }}</td>

                            <td>{{ $item->namakategori }}</td>

                            <td>{{ $item->namapenerbit }}</td>

                            <td>

                                @if($item->stok > 0)

                                <span class="badge badge-success">

                                    {{ $item->stok }}

                                </span>

                                @else

                                <span class="badge badge-danger">

                                    Habis

                                </span>

                                @endif

                            </td>

                            <td>

                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <a href="/buku/delete/{{ $item->id }}"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus buku?')">

                                    <i class="fas fa-trash"></i>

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

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="/buku/store"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header bg-primary">

                    <h5 class="modal-title">

                        Tambah Buku

                    </h5>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Cover Buku</label>

                        <input type="file"
                            name="cover"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Kode Buku</label>

                        <input type="text"
                            name="kodebuku"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Judul Buku</label>

                        <input type="text"
                            name="judul"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Penulis</label>

                        <input type="text"
                            name="penulis"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Deskripsi Buku</label>

                        <textarea name="deskripsi"
                            rows="4"
                            class="form-control"></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-4">

                            <div class="form-group">

                                <label>Kategori</label>

                                <select name="kategoriid"
                                    class="form-control">

                                    @foreach($kategori as $k)

                                    <option value="{{ $k->id }}">

                                        {{ $k->namakategori }}

                                    </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="form-group">

                                <label>Penerbit</label>

                                <select name="penerbitid"
                                    class="form-control">

                                    @foreach($penerbit as $p)

                                    <option value="{{ $p->id }}">

                                        {{ $p->namapenerbit }}

                                    </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="form-group">

                                <label>Rak</label>

                                <select name="rakid"
                                    class="form-control">

                                    @foreach($rak as $r)

                                    <option value="{{ $r->id }}">

                                        {{ $r->namarak }}

                                    </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Tahun</label>

                                <input type="number"
                                    name="tahunterbit"
                                    class="form-control">

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>Stok</label>

                                <input type="number"
                                    name="stok"
                                    class="form-control">

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        class="btn btn-primary">

                        Simpan Buku

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@foreach($buku as $item)

<div class="modal fade" id="edit{{ $item->id }}">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form action="/buku/update/{{ $item->id }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="modal-header bg-warning">

                    <h5 class="modal-title">
                        Edit Buku
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Cover Baru</label>

                        <input type="file"
                            name="cover"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Kode Buku</label>

                        <input type="text"
                            name="kodebuku"
                            value="{{ $item->kodebuku }}"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Judul Buku</label>

                        <input type="text"
                            name="judul"
                            value="{{ $item->judul }}"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Penulis</label>

                        <input type="text"
                            name="penulis"
                            value="{{ $item->penulis }}"
                            class="form-control">

                    </div>

                    <div class="form-group">

                        <label>Deskripsi</label>

                        <textarea
                            name="deskripsi"
                            rows="4"
                            class="form-control">{{ $item->deskripsi }}</textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-4">

                            <label>Kategori</label>

                            <select name="kategoriid"
                                class="form-control">

                                @foreach($kategori as $k)

                                <option value="{{ $k->id }}"
                                    {{ $item->kategoriid == $k->id ? 'selected' : '' }}>

                                    {{ $k->namakategori }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-4">

                            <label>Penerbit</label>

                            <select name="penerbitid"
                                class="form-control">

                                @foreach($penerbit as $p)

                                <option value="{{ $p->id }}"
                                    {{ $item->penerbitid == $p->id ? 'selected' : '' }}>

                                    {{ $p->namapenerbit }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-4">

                            <label>Rak</label>

                            <select name="rakid"
                                class="form-control">

                                @foreach($rak as $r)

                                <option value="{{ $r->id }}"
                                    {{ $item->rakid == $r->id ? 'selected' : '' }}>

                                    {{ $r->namarak }}

                                </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <br>

                    <div class="row">

                        <div class="col-md-6">

                            <label>Tahun Terbit</label>

                            <input type="number"
                                name="tahunterbit"
                                value="{{ $item->tahunterbit }}"
                                class="form-control">

                        </div>

                        <div class="col-md-6">

                            <label>Stok</label>

                            <input type="number"
                                name="stok"
                                value="{{ $item->stok }}"
                                class="form-control">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Tutup

                    </button>

                    <button type="submit"
                        class="btn btn-warning">

                        Update Buku

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endforeach

@endsection