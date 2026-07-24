@php
    $transaksi = $transaksi ?? null;
@endphp

<div class="row g-4">

    <!-- Mobil -->
    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-car-front-fill text-success me-2"></i>

            Pilih Mobil

        </label>

        <select
            name="mobil_id"
            class="form-select @error('mobil_id') is-invalid @enderror"
            required>

            <option value="">-- Pilih Mobil --</option>

            @foreach($mobils as $mobil)

                <option value="{{ $mobil->id }}"
                    @selected(old('mobil_id',$transaksi->mobil_id ?? '')==$mobil->id)>

                    {{ $mobil->merek }}
                    {{ $mobil->model }}
                    ({{ $mobil->plat_nomor }})

                </option>

            @endforeach

        </select>

        @error('mobil_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- Status -->

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-check-circle-fill text-success me-2"></i>

            Status

        </label>

        <select
            name="status"
            class="form-select @error('status') is-invalid @enderror"
            required>

            @foreach(['berjalan','selesai','dibatalkan'] as $status)

                <option value="{{ $status }}"
                    @selected(old('status',$transaksi->status ?? '')==$status)>

                    {{ ucfirst($status) }}

                </option>

            @endforeach

        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- Nama -->

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-person-fill text-success me-2"></i>

            Nama Pelanggan

        </label>

        <input
            type="text"
            name="nama_pelanggan"
            class="form-control @error('nama_pelanggan') is-invalid @enderror"
            placeholder="Masukkan nama pelanggan"
            value="{{ old('nama_pelanggan',$transaksi->nama_pelanggan ?? '') }}"
            required>

        @error('nama_pelanggan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- HP -->

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-telephone-fill text-success me-2"></i>

            Nomor HP

        </label>

        <input
            type="text"
            name="no_hp_pelanggan"
            class="form-control @error('no_hp_pelanggan') is-invalid @enderror"
            placeholder="08xxxxxxxxxx"
            value="{{ old('no_hp_pelanggan',$transaksi->no_hp_pelanggan ?? '') }}"
            required>

        @error('no_hp_pelanggan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- Mulai -->

    <div class="col-md-4">

        <label class="form-label fw-semibold">

            <i class="bi bi-calendar-event text-success me-2"></i>

            Tanggal Mulai

        </label>

        <input
            type="date"
            name="tanggal_mulai"
            class="form-control @error('tanggal_mulai') is-invalid @enderror"
            value="{{ old('tanggal_mulai',$transaksi->tanggal_mulai ?? '') }}"
            required>

        @error('tanggal_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- Selesai -->

    <div class="col-md-4">

        <label class="form-label fw-semibold">

            <i class="bi bi-calendar-check text-success me-2"></i>

            Tanggal Selesai

        </label>

        <input
            type="date"
            name="tanggal_selesai"
            class="form-control @error('tanggal_selesai') is-invalid @enderror"
            value="{{ old('tanggal_selesai',$transaksi->tanggal_selesai ?? '') }}"
            required>

        @error('tanggal_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- Total -->

    <div class="col-md-4">

        <label class="form-label fw-semibold">

            <i class="bi bi-cash-stack text-success me-2"></i>

            Total Biaya

        </label>

        <input
            type="number"
            name="total_biaya"
            class="form-control @error('total_biaya') is-invalid @enderror"
            placeholder="500000"
            value="{{ old('total_biaya',$transaksi->total_biaya ?? '') }}"
            required>

        @error('total_biaya')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

    <!-- Alert -->

    <div class="col-12">

        <div class="alert alert-success mb-0">

            <i class="bi bi-lightbulb-fill me-2"></i>

            Pastikan data transaksi telah sesuai sebelum disimpan.

        </div>

    </div>

</div>