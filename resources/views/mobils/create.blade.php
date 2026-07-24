@extends('layouts.app')

@section('title', 'Tambah Mobil')

@section('content')

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-plus-circle-fill text-success"></i>

                Tambah Armada Mobil

            </h1>

            <p class="text-muted">

                Tambahkan data kendaraan baru ke dalam sistem.

            </p>

        </div>

        <a href="{{ route('mobils.index') }}"
           class="btn btn-outline-success">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</section>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('mobils.store') }}" method="POST">

            @csrf

            @include('mobils._form')

            <div class="mt-4 d-flex gap-3">

                <button type="submit" class="btn btn-success">

                    <i class="bi bi-check-circle me-2"></i>

                    Simpan Data

                </button>

                <a href="{{ route('mobils.index') }}"
                   class="btn btn-outline-secondary">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection