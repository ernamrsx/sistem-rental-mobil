@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')

<!-- ================= HEADER ================= -->

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-receipt-cutoff text-success"></i>

                Detail Transaksi

            </h1>

            <p class="text-muted mb-0">

                Informasi lengkap transaksi penyewaan kendaraan.

            </p>

        </div>

        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-success">

            <i class="bi bi-arrow-left me-2"></i>

            Kembali

        </a>

    </div>

</section>

<!-- ================= DETAIL ================= -->

<div class="card">

    <div class="card-body p-5">

        <div class="row align-items-center">

            <!-- ICON -->

            <div class="col-lg-4 text-center">

                <div class="bg-light rounded-4 p-5">

                    <i class="bi bi-receipt-cutoff display-1 text-success"></i>

                    <h3 class="mt-3 fw-bold">

                        {{ $transaksi->nama_pelanggan }}

                    </h3>

                    <p class="text-muted">

                        Pelanggan Rental Mobil

                    </p>

                </div>

            </div>

            <!-- DETAIL -->

            <div class="col-lg-8">

                <table class="table table-borderless align-middle">

                    <tr>

                        <th width="220">

                            Mobil

                        </th>

                        <td>

                            {{ $transaksi->mobil->merek }}
                            {{ $transaksi->mobil->model }}
                            ({{ $transaksi->mobil->plat_nomor }})

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Nama Pelanggan

                        </th>

                        <td>

                            {{ $transaksi->nama_pelanggan }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Nomor HP

                        </th>

                        <td>

                            {{ $transaksi->no_hp_pelanggan }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Tanggal Mulai

                        </th>

                        <td>

                            {{ $transaksi->tanggal_mulai }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Tanggal Selesai

                        </th>

                        <td>

                            {{ $transaksi->tanggal_selesai }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Total Biaya

                        </th>

                        <td class="fw-bold text-success">

                            Rp {{ number_format($transaksi->total_biaya,0,',','.') }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Status

                        </th>

                        <td>

                            @if($transaksi->status=='berjalan')

                                <span class="badge bg-warning text-dark">

                                    Berjalan

                                </span>

                            @elseif($transaksi->status=='selesai')

                                <span class="badge bg-success">

                                    Selesai

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Dibatalkan

                                </span>

                            @endif

                        </td>

                    </tr>

                </table>

                <div class="mt-4">

                    <a href="{{ route('transaksis.edit',$transaksi) }}"
                        class="btn btn-success">

                        <i class="bi bi-pencil-square me-2"></i>

                        Edit Transaksi

                    </a>

                    <a href="{{ route('transaksis.index') }}"
                        class="btn btn-outline-secondary">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection