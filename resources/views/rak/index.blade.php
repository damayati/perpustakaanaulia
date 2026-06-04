@extends('layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">

            <h1>Data Rak</h1>

            <button class="btn btn-primary"
                data-toggle="modal"
                data-target="#modalTambah">

                <i class="fas fa-plus"></i>
                Tambah Rak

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

                            <th>No</th>
                            <th>Kode Rak</th>
                            <th>Nama Rak</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($rak as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->koderak }}</td>

                            <td>{{ $item->namarak }}</td>

                            <td>{{ $item->lokasi }}</td>

                            <td>

                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <a href="/rak/delete/{{ $item->id }}"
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

                                    <form action="/rak/update/{{ $item->id }}"
                                        method="POST">

                                        @csrf

                                        <div class="modal-header bg-warning">

                                            <h5 class="modal-title">
                                                Edit Rak
                                            </h5>

                                            <button type="button"
                                                class="close"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>

                                        <div class="modal-body">

                                            <div class="form-group">

                                                <label>Kode Rak</label>

                                                <input type="text"
                                                    name="koderak"
                                                    class="form-control"
                                                    value="{{ $item->koderak }}"
                                                    required>

                                            </div>

                                            <div class="form-group">

                                                <label>Nama Rak</label>

                                                <input type="text"
                                                    name="namarak"
                                                    class="form-control"
                                                    value="{{ $item->namarak }}"
                                                    required>

                                            </div>

                                            <div class="form-group">

                                                <label>Lokasi</label>

                                                <input type="text"
                                                    name="lokasi"
                                                    class="form-control"
                                                    value="{{ $item->lokasi }}"
                                                    required>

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

            <form action="/rak/store" method="POST">

                @csrf

                <div class="modal-header bg-primary">

                    <h5 class="modal-title">

                        Tambah Rak

                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Kode Rak</label>

                        <input type="text"
                            name="koderak"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Nama Rak</label>

                        <input type="text"
                            name="namarak"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Lokasi</label>

                        <input type="text"
                            name="lokasi"
                            class="form-control"
                            required>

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