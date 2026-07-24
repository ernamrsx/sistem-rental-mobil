@extends('layouts.app')

@section('title','Data Transaksi')

@section('content')

<!-- ================= HEADER ================= -->

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h1 class="fw-bold">

                <i class="bi bi-receipt-cutoff text-success"></i>

                Data Transaksi Rental

            </h1>

            <p class="text-muted mb-0">

                Kelola seluruh transaksi penyewaan kendaraan pelanggan.

            </p>

        </div>

        <a href="{{ route('transaksis.create') }}" class="btn btn-success">

            <i class="bi bi-plus-circle me-2"></i>

            Tambah Transaksi

        </a>

    </div>

</section>


<!-- ================= TABLE ================= -->

<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                <tr>

                    <th>No</th>

                    <th>Pelanggan</th>

                    <th>No HP</th>

                    <th>Mobil</th>

                    <th>Mulai</th>

                    <th>Selesai</th>

                    <th>Total</th>

                    <th>Status</th>

                    <th class="text-end">

                        Aksi

                    </th>

                </tr>

                </thead>

                <tbody>

                @forelse($transaksis as $trx)

                <tr>

                    <td>

                        {{ $loop->iteration + ($transaksis->currentPage()-1)*$transaksis->perPage() }}

                    </td>

                    <td class="fw-semibold">

                        {{ $trx->nama_pelanggan }}

                    </td>

                    <td>

                        {{ $trx->no_hp_pelanggan }}

                    </td>

                    <td>

                        {{ $trx->mobil->merek }}

                        {{ $trx->mobil->model }}

                    </td>

                    <td>

                        {{ $trx->tanggal_mulai }}

                    </td>

                    <td>

                        {{ $trx->tanggal_selesai }}

                    </td>

                    <td class="fw-bold text-success">

                        Rp {{ number_format($trx->total_biaya,0,',','.') }}

                    </td>

                    <td>

                        @if($trx->status=='berjalan')

                            <span class="badge bg-warning text-dark">

                                Berjalan

                            </span>

                        @elseif($trx->status=='selesai')

                            <span class="badge bg-success">

                                Selesai

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Dibatalkan

                            </span>

                        @endif

                    </td>

                    <td class="text-end">

                        <a href="{{ route('transaksis.show',$trx) }}"

                            class="btn btn-sm btn-outline-primary rounded-pill">

                            <i class="bi bi-eye"></i>

                        </a>

                        <a href="{{ route('transaksis.edit',$trx) }}"

                            class="btn btn-sm btn-outline-warning rounded-pill">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('transaksis.destroy',$trx) }}"

                              method="POST"

                              class="d-inline"

                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-outline-danger rounded-pill">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="9" class="text-center py-5">

                        <i class="bi bi-receipt display-1 text-success opacity-25"></i>

                        <h5 class="mt-3">

                            Belum Ada Data Transaksi

                        </h5>

                        <p class="text-muted">

                            Tambahkan transaksi pertama Anda.

                        </p>

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="d-flex justify-content-center mt-4">

    {{ $transaksis->links() }}

</div>

@endsection