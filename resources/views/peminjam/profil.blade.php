@extends('layouts.apppeminjam')

@section('content')

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="card shadow border-0"
                 style="border-radius:20px; overflow:hidden;">

                {{-- HEADER --}}
                <div class="bg-primary text-white p-5 text-center">

                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                         width="120"
                         class="img-circle shadow mb-3">

                    <h3 class="font-weight-bold">

                        {{ $peminjam->nama }}

                    </h3>

                    <p class="mb-0">

                        Peminjam Perpustakaan Digital

                    </p>

                </div>

                {{-- BODY --}}
                <div class="card-body p-4">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <div class="border rounded p-3">

                                <small class="text-muted">
                                    Username
                                </small>

                                <h5 class="font-weight-bold">

                                    {{ $peminjam->username }}

                                </h5>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="border rounded p-3">

                                <small class="text-muted">
                                    Jurusan
                                </small>

                                <h5 class="font-weight-bold">

                                    {{ $peminjam->jurusan }}

                                </h5>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="border rounded p-3">

                                <small class="text-muted">
                                    Telepon
                                </small>

                                <h5 class="font-weight-bold">

                                    {{ $peminjam->telepon ?? '-' }}

                                </h5>

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">

                            <div class="border rounded p-3">

                                <small class="text-muted">
                                    Alamat
                                </small>

                                <h5 class="font-weight-bold">

                                    {{ $peminjam->alamat ?? '-' }}

                                </h5>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection