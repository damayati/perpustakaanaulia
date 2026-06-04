@extends('layouts.apppeminjam')

@section('content')

<div class="container-fluid">

    <div class="card shadow border-0">

        <div class="card-header bg-success">

            <h3 class="card-title">

                Buku Saya

            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                @forelse($bukusaya as $item)

                <div class="col-md-4 mb-4">

                    <div class="card shadow-sm h-100">

                        <img src="{{ asset('coverbuku/' . $item->cover) }}"
                             height="250"
                             style="object-fit:cover;">

                        <div class="card-body">

                            <h5 class="font-weight-bold">

                                {{ $item->judul }}

                            </h5>

                            <p>

                                {{ $item->penulis }}

                            </p>

                            <span class="badge badge-success">

                                Sedang Dipinjam

                            </span>

                        </div>

                    </div>

                </div>

                @empty

                <div class="col-12">

                    <div class="alert alert-info">

                        Belum ada buku dipinjam

                    </div>

                </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection