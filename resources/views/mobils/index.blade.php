@extends('layouts.app')

@section('title', 'Data Armada')

@section('content')

<!-- ================= HEADER ================= -->

<section class="mb-5">

    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>

            <h1 class="fw-bold mb-2">

                <i class="bi bi-car-front-fill text-success"></i>

                Data Armada Mobil

            </h1>

            <p class="text-muted mb-0">

                Kelola seluruh kendaraan yang tersedia pada sistem rental mobil.

            </p>

        </div>

        <a href="{{ route('mobils.create') }}" class="btn btn-success">

            <i class="bi bi-plus-circle me-2"></i>

            Tambah Mobil

        </a>

    </div>

</section>


<!-- ================= TABLE ================= -->

<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle table-hover">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Merek</th>

                        <th>Model</th>

                        <th>Tahun</th>

                        <th>Plat Nomor</th>

                        <th>Harga / Hari</th>

                        <th>Status</th>

                        <th class="text-end">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($mobils as $mobil)

                <tr>

                    <td>

                        {{ $loop->iteration + ($mobils->currentPage()-1)*$mobils->perPage() }}

                    </td>

                    <td class="fw-semibold">

                        {{ $mobil->merek }}

                    </td>

                    <td>

                        {{ $mobil->model }}

                    </td>

                    <td>

                        {{ $mobil->tahun }}

                    </td>

                    <td>

                        {{ $mobil->plat_nomor }}

                    </td>

                    <td class="fw-semibold text-success">

                        Rp {{ number_format($mobil->harga_sewa_per_hari,0,',','.') }}

                    </td>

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

                                {{ ucfirst($mobil->status) }}

                            </span>

                        @endif

                    </td>

                    <td class="text-end">

                        <a href="{{ route('mobils.show',$mobil) }}"

                           class="btn btn-sm btn-outline-primary rounded-pill">

                            <i class="bi bi-eye"></i>

                        </a>

                        <a href="{{ route('mobils.edit',$mobil) }}"

                           class="btn btn-sm btn-outline-warning rounded-pill">

                            <i class="bi bi-pencil-square"></i>

                        </a>

                        <form action="{{ route('mobils.destroy',$mobil) }}"

                              method="POST"

                              class="d-inline"

                              onsubmit="return confirm('Yakin ingin menghapus mobil ini?')">

                            @csrf

                            @method('DELETE')

                            <button

                                class="btn btn-sm btn-outline-danger rounded-pill">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="8" class="text-center py-5">

                        <i class="bi bi-car-front display-1 text-success opacity-25"></i>

                        <h5 class="mt-3">

                            Belum Ada Data Armada

                        </h5>

                        <p class="text-muted">

                            Silakan tambahkan mobil pertama Anda.

                        </p>

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- ================= PAGINATION ================= -->

<div class="d-flex justify-content-center mt-4">

    {{ $mobils->links() }}

</div>

@endsection