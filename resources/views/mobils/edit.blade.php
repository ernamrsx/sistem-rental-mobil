@extends('layouts.app')

@section('title', 'Edit Mobil')

@section('content')

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-pencil-square text-success"></i>

                Edit Data Mobil

            </h1>

            <p class="text-muted mb-0">

                Perbarui informasi kendaraan yang telah terdaftar.

            </p>

        </div>

        <a href="{{ route('mobils.index') }}" class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-2"></i>

            Kembali

        </a>

    </div>

</section>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('mobils.update', $mobil) }}" method="POST">

            @csrf
            @method('PUT')

            @include('mobils._form', ['mobil' => $mobil])

            <div class="mt-4 d-flex gap-3">

                <button type="submit" class="btn btn-success">

                    <i class="bi bi-check-circle me-2"></i>

                    Simpan Perubahan

                </button>

                <a href="{{ route('mobils.index') }}" class="btn btn-outline-secondary">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection