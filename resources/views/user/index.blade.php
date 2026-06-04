@extends('layouts.app')

@section('content')

<section class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1>User Admin & Petugas</h1>
            </div>

            <div class="col-sm-6 text-right">

                <button class="btn btn-primary"
                    data-toggle="modal"
                    data-target="#modalTambah">

                    <i class="fas fa-plus"></i>
                    Tambah User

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

        @if ($errors->any())

            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>

        @endif

        <div class="card">

            <div class="card-header bg-primary">

                <h3 class="card-title">
                    Data User Login
                </h3>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="bg-light">

                        <tr>

                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th width="170">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($user as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama }}</td>

                            <td>{{ $item->username }}</td>

                            <td>

                                @if($item->role == 'admin')

                                    <span class="badge badge-danger">
                                        Admin
                                    </span>

                                @else

                                    <span class="badge badge-success">
                                        Petugas
                                    </span>

                                @endif

                            </td>

                            <td>

                                <button
                                    class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#edit{{ $item->id }}">

                                    <i class="fas fa-edit"></i>

                                </button>

                                <a href="/user/delete/{{ $item->id }}"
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

                                    <form action="/user/update/{{ $item->id }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header bg-warning">

                                            <h5 class="modal-title">
                                                Edit User
                                            </h5>

                                            <button type="button"
                                                class="close"
                                                data-dismiss="modal">

                                                &times;

                                            </button>

                                        </div>

                                        <div class="modal-body">

                                            <div class="form-group">

                                                <label>Nama</label>

                                                <input type="text"
                                                    name="nama"
                                                    class="form-control"
                                                    value="{{ $item->nama }}"
                                                    required>

                                            </div>

                                            <div class="form-group">

                                                <label>Username</label>

                                                <input type="text"
                                                    name="username"
                                                    class="form-control"
                                                    value="{{ $item->username }}"
                                                    required>

                                            </div>

                                            <div class="form-group">

                                                <label>Password Baru</label>

                                                <input type="password"
                                                    name="password"
                                                    class="form-control">

                                            </div>

                                            <div class="form-group">

                                                <label>Role</label>

                                                <select name="role"
                                                    class="form-control">

                                                    <option value="admin"
                                                        {{ $item->role == 'admin' ? 'selected' : '' }}>
                                                        Admin
                                                    </option>

                                                    <option value="petugas"
                                                        {{ $item->role == 'petugas' ? 'selected' : '' }}>
                                                        Petugas
                                                    </option>

                                                </select>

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

            <form action="/user/store"
                method="POST">

                @csrf

                <div class="modal-header bg-primary">

                    <h5 class="modal-title">
                        Tambah User
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        &times;

                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">

                        <label>Nama</label>

                        <input type="text"
                            name="nama"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Username</label>

                        <input type="text"
                            name="username"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Password</label>

                        <input type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Role</label>

                        <select name="role"
                            class="form-control">

                            <option value="admin">
                                Admin
                            </option>

                            <option value="petugas">
                                Petugas
                            </option>

                        </select>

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