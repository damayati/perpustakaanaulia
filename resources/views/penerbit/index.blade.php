@extends('layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>Data Penerbit</h1>
            </div>

            <div class="col-sm-6 text-right">

                <button class="btn btn-primary"
                    data-toggle="modal"
                    data-target="#modalTambah">

                    <i class="fas fa-plus"></i>
                    Tambah Penerbit

                </button>

            </div>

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

        <div class="card">

            <div class="card-header bg-primary">

                <h3 class="card-title">
                    Data Penerbit Perpustakaan
                </h3>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="bg-light">

                        <tr>

                            <th>No</th>
                            <th>Nama Penerbit</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($penerbit as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->namapenerbit }}</td>

                            <td>{{ $item->alamat }}</td>

                            <td>{{ $item->telepon }}</td>

                            <td>

                                <button
                                    class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <a href="/penerbit/delete/{{ $item->id }}"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')">

                                    <i class="fas fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="edit{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form action="/penerbit/update/{{ $item->id }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning">

                                            <h5 class="modal-title">
                                                Edit Penerbit
                                            </h5>

                                            <button type="button"
                                                class="close"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>

                                        <div class="modal-body">

                                            <div class="form-group">

                                                <label>Nama Penerbit</label>

                                                <input type="text"
                                                    name="namapenerbit"
                                                    class="form-control"
                                                    value="{{ $item->namapenerbit }}"
                                                    required>

                                            </div>

                                            <div class="form-group">

                                                <label>Alamat</label>

                                                <textarea name="alamat"
                                                    class="form-control">{{ $item->alamat }}</textarea>

                                            </div>

                                            <div class="form-group">

                                                <label>Telepon</label>

                                                <input type="text"
                                                    name="telepon"
                                                    class="form-control"
                                                    value="{{ $item->telepon }}">

                                            </div>

                                        </div>

                                        <div class="modal-footer">

                                            <button type="submit"
                                                class="btn btn-warning">

                                                Update

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/penerbit/store"
                method="POST">

                @csrf

                <div class="modal-header bg-primary">

                    <h5 class="modal-title">
                        Tambah Penerbit
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Nama Penerbit</label>

                        <input type="text"
                            name="namapenerbit"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Alamat</label>

                        <textarea name="alamat"
                            class="form-control"></textarea>

                    </div>

                    <div class="form-group">

                        <label>Telepon</label>

                        <input type="text"
                            name="telepon"
                            class="form-control">

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection