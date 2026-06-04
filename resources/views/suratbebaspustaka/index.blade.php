@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-primary">

        <h3 class="card-title">
            Surat Bebas Pustaka
        </h3>

        <div class="card-tools">

            <button class="btn btn-light btn-sm"
                data-toggle="modal"
                data-target="#tambahModal">

                <i class="fas fa-plus"></i>
                Tambah Surat

            </button>

        </div>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <div class="table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="bg-light">

                    <tr>

                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Tanggal Surat</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($surat as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>{{ $item->tanggalsurat }}</td>

                        <td>

                            @if($item->status == 'selesai')

                                <span class="badge badge-success">
                                    Selesai
                                </span>

                            @else

                                <span class="badge badge-warning">
                                    Diproses
                                </span>

                            @endif

                        </td>

                        <td>{{ $item->keterangan }}</td>

                        <td>

                            <button class="btn btn-warning btn-sm"
                                data-toggle="modal"
                                data-target="#edit{{ $item->id }}">

                                Edit

                            </button>

                            <a href="/suratbebaspustaka/delete/{{ $item->id }}"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus data?')">

                                Hapus

                            </a>

                        </td>

                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="edit{{ $item->id }}">

                        <div class="modal-dialog">

                            <form action="/suratbebaspustaka/update/{{ $item->id }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <div class="modal-content">

                                    <div class="modal-header bg-warning">

                                        <h5>Edit Surat</h5>

                                    </div>

                                    <div class="modal-body">

                                        <div class="form-group">

                                            <label>Peminjam</label>

                                            <select name="peminjamid"
                                                class="form-control"
                                                required>

                                                @foreach($peminjam as $p)

                                                <option value="{{ $p->id }}"
                                                    {{ $item->peminjamid == $p->id ? 'selected' : '' }}>

                                                    {{ $p->nama }}

                                                </option>

                                                @endforeach

                                            </select>

                                        </div>

                                        <div class="form-group">

                                            <label>Tanggal Surat</label>

                                            <input type="date"
                                                name="tanggalsurat"
                                                class="form-control"
                                                value="{{ $item->tanggalsurat }}"
                                                required>

                                        </div>

                                        <div class="form-group">

                                            <label>Status</label>

                                            <select name="status"
                                                class="form-control">

                                                <option value="diproses">
                                                    Diproses
                                                </option>

                                                <option value="selesai">
                                                    Selesai
                                                </option>

                                            </select>

                                        </div>

                                        <div class="form-group">

                                            <label>Keterangan</label>

                                            <textarea name="keterangan"
                                                class="form-control">{{ $item->keterangan }}</textarea>

                                        </div>

                                    </div>

                                    <div class="modal-footer">

                                        <button class="btn btn-warning">
                                            Update
                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahModal">

    <div class="modal-dialog">

        <form action="/suratbebaspustaka/store"
            method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header bg-primary">

                    <h5>Tambah Surat</h5>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Peminjam</label>

                        <select name="peminjamid"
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

                    <div class="form-group">

                        <label>Tanggal Surat</label>

                        <input type="date"
                            name="tanggalsurat"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select name="status"
                            class="form-control">

                            <option value="diproses">
                                Diproses
                            </option>

                            <option value="selesai">
                                Selesai
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Keterangan</label>

                        <textarea name="keterangan"
                            class="form-control"></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-primary">
                        Simpan
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection