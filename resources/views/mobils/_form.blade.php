@php
    $mobil = $mobil ?? null;
@endphp

<div class="row g-4">

    <!-- Merek -->
    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-building text-success me-2"></i>

            Merek Mobil

        </label>

        <input type="text"
               name="merek"
               class="form-control @error('merek') is-invalid @enderror"
               placeholder="Contoh: Toyota"
               value="{{ old('merek', $mobil->merek ?? '') }}"
               required>

        @error('merek')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Model -->
    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-car-front-fill text-success me-2"></i>

            Model Mobil

        </label>

        <input type="text"
               name="model"
               class="form-control @error('model') is-invalid @enderror"
               placeholder="Contoh: Avanza"
               value="{{ old('model', $mobil->model ?? '') }}"
               required>

        @error('model')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Tahun -->
    <div class="col-md-4">

        <label class="form-label fw-semibold">

            <i class="bi bi-calendar-event text-success me-2"></i>

            Tahun

        </label>

        <input type="number"
               name="tahun"
               class="form-control @error('tahun') is-invalid @enderror"
               placeholder="2025"
               value="{{ old('tahun', $mobil->tahun ?? '') }}"
               required>

        @error('tahun')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Plat -->
    <div class="col-md-4">

        <label class="form-label fw-semibold">

            <i class="bi bi-credit-card-2-front text-success me-2"></i>

            Plat Nomor

        </label>

        <input type="text"
               name="plat_nomor"
               class="form-control @error('plat_nomor') is-invalid @enderror"
               placeholder="B 1234 ABC"
               value="{{ old('plat_nomor', $mobil->plat_nomor ?? '') }}"
               required>

        @error('plat_nomor')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Harga -->
    <div class="col-md-4">

        <label class="form-label fw-semibold">

            <i class="bi bi-cash-stack text-success me-2"></i>

            Harga Sewa / Hari

        </label>

        <input type="number"
               name="harga_sewa_per_hari"
               class="form-control @error('harga_sewa_per_hari') is-invalid @enderror"
               placeholder="300000"
               value="{{ old('harga_sewa_per_hari', $mobil->harga_sewa_per_hari ?? '') }}"
               required>

        @error('harga_sewa_per_hari')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Status -->
    <div class="col-md-6">

        <label class="form-label fw-semibold">

            <i class="bi bi-check-circle-fill text-success me-2"></i>

            Status Kendaraan

        </label>

        <select
            name="status"
            class="form-select @error('status') is-invalid @enderror"
            required>

            @foreach(['tersedia','disewa','maintenance'] as $status)

                <option value="{{ $status }}"
                    @selected(old('status', $mobil->status ?? '') == $status)>

                    {{ ucfirst($status) }}

                </option>

            @endforeach

        </select>

        @error('status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <!-- Info -->
    <div class="col-md-6 d-flex align-items-end">

        <div class="alert alert-success w-100 mb-0">

            <i class="bi bi-lightbulb-fill me-2"></i>

            Pastikan data kendaraan telah diisi dengan benar sebelum disimpan.

        </div>

    </div>

</div>