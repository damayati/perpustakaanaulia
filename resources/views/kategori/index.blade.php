@extends('layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">

            <h1>Data Kategori</h1>

            <!-- BUTTON TAMBAH -->
            <button class="btn btn-primary"
                data-toggle="modal"
                data-target="#modalTambah">

                <i class="fas fa-plus"></i>
                Tambah Kategori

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

        <div class="card">

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="bg-primary">

                        <tr>

                            <th width="50">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="200">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($kategori as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->namakategori }}</td>

                            <td>{{ $item->deskripsi }}</td>

                            <td>

                                <!-- BUTTON EDIT -->
                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <!-- DELETE -->
                                <a href="/kategori/delete/{{ $item->id }}"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data?')">

                                    <i class="fas fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                        <!-- MODAL EDIT -->
                        <div class="modal fade"
                            id="edit{{ $item->id }}">

                            <div class="modal-dialog">

                                <div class="modal-content">

                                    <form action="/kategori/update/{{ $item->id }}"
                                        method="POST">

                                        @csrf

                                        <div class="modal-header bg-warning">

                                            <h5 class="modal-title">

                                                Edit Kategori

                                            </h5>

                                            <button type="button"
                                                class="close"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>

                                        <div class="modal-body">

                                            <div class="form-group">

                                                <label>Nama Kategori</label>

                                                <input type="text"
                                                    name="namakategori"
                                                    class="form-control"
                                                    value="{{ $item->namakategori }}"
                                                    required>

                                            </div>

                                            <div class="form-group">

                                                <label>Deskripsi</label>

                                                <textarea name="deskripsi"
                                                    class="form-control">{{ $item->deskripsi }}</textarea>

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

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <form action="/kategori/store" method="POST">

                @csrf

                <div class="modal-header bg-primary">

                    <h5 class="modal-title">

                        Tambah Kategori

                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Nama Kategori</label>

                        <input type="text"
                            name="namakategori"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Deskripsi</label>

                        <textarea name="deskripsi"
                            class="form-control"></textarea>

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