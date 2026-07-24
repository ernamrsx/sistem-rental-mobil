@extends('layouts.app')

@section('title', 'Detail Mobil')

@section('content')

<!-- ================= HEADER ================= -->

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-car-front-fill text-success"></i>

                Detail Armada Mobil

            </h1>

            <p class="text-muted mb-0">

                Informasi lengkap kendaraan beserta riwayat penyewaannya.

            </p>

        </div>

        <a href="{{ route('mobils.index') }}"
            class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-2"></i>

            Kembali

        </a>

    </div>

</section>

<!-- ================= DETAIL ================= -->

<div class="card mb-5">

    <div class="card-body p-5">

        <div class="row align-items-center">

            <div class="col-lg-4 text-center">

                <div class="bg-light rounded-4 p-5">

                    <i class="bi bi-car-front-fill text-success display-1"></i>

                    <h3 class="mt-3 fw-bold">

                        {{ $mobil->merek }}

                    </h3>

                    <p class="text-muted">

                        {{ $mobil->model }}

                    </p>

                </div>

            </div>

            <div class="col-lg-8">

                <table class="table table-borderless align-middle">

                    <tr>

                        <th width="220">

                            Merek

                        </th>

                        <td>

                            {{ $mobil->merek }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Model

                        </th>

                        <td>

                            {{ $mobil->model }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Tahun

                        </th>

                        <td>

                            {{ $mobil->tahun }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Plat Nomor

                        </th>

                        <td>

                            {{ $mobil->plat_nomor }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Harga Sewa / Hari

                        </th>

                        <td class="fw-bold text-success">

                            Rp {{ number_format($mobil->harga_sewa_per_hari,0,',','.') }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Status

                        </th>

                        <td>

                            @if($mobil->status=='tersedia')

                                <span class="badge bg-success">

                                    Tersedia

                                </span>

                            @elseif($mobil->status=='disewa')

                                <span class="badge bg-warning text-dark">

                                    Disewa

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Maintenance

                                </span>

                            @endif

                        </td>

                    </tr>

                </table>

                <div class="mt-4">

                    <a href="{{ route('mobils.edit',$mobil) }}"
                        class="btn btn-success">

                        <i class="bi bi-pencil-square me-2"></i>

                        Edit Mobil

                    </a>

                    <a href="{{ route('mobils.index') }}"
                        class="btn btn-outline-secondary">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ================= RIWAYAT ================= -->

<div class="card">

    <div class="card-header bg-white border-0 pt-4">

        <h4 class="fw-bold">

            <i class="bi bi-clock-history text-success me-2"></i>

            Riwayat Transaksi

        </h4>

        <p class="text-muted mb-0">

            Daftar seluruh transaksi penyewaan kendaraan ini.

        </p>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        <th>Pelanggan</th>

                        <th>Tanggal Mulai</th>

                        <th>Tanggal Selesai</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($mobil->transaksis as $t)

                    <tr>

                        <td class="fw-semibold">

                            {{ $t->nama_pelanggan }}

                        </td>

                        <td>

                            {{ $t->tanggal_mulai }}

                        </td>

                        <td>

                            {{ $t->tanggal_selesai }}

                        </td>

                        <td>

                            @if($t->status=='berlangsung')

                                <span class="badge bg-warning text-dark">

                                    Berlangsung

                                </span>

                            @elseif($t->status=='selesai')

                                <span class="badge bg-success">

                                    Selesai

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    {{ ucfirst($t->status) }}

                                </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4" class="text-center py-5">

                            <i class="bi bi-receipt display-4 text-success opacity-25"></i>

                            <h5 class="mt-3">

                                Belum Ada Riwayat Transaksi

                            </h5>

                            <p class="text-muted">

                                Mobil ini belum pernah disewa.

                            </p>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection