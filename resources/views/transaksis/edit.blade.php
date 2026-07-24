@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-pencil-square text-success"></i>

                Edit Transaksi Rental

            </h1>

            <p class="text-muted mb-0">

                Perbarui informasi transaksi penyewaan kendaraan.

            </p>

        </div>

        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-2"></i>

            Kembali

        </a>

    </div>

</section>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('transaksis.update', $transaksi) }}" method="POST">

            @csrf
            @method('PUT')

            @include('transaksis._form', ['transaksi' => $transaksi])

            <div class="mt-4 d-flex gap-3">

                <button type="submit" class="btn btn-success">

                    <i class="bi bi-check-circle me-2"></i>

                    Simpan Perubahan

                </button>

                <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection