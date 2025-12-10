@extends('templates.app')

@section('content')
<div class="container my-5">
    {{-- Main Card Container - Tema Bioskop: Gelap & Elegan --}}
    <div class="card shadow-2xl mx-auto border-0" style="max-width: 600px; border-radius: 1rem; background-color: #2c3e50;">

        {{-- Header dengan tema Bioskop (Warna Gelap & Aksen Merah) --}}
        <div class="card-header text-white text-center py-4" style="background-color: #c0392b; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h4 class="mb-0 fw-bold">
                <i class="fas fa-edit me-3"></i> Edit Detail Promo
            </h4>
        </div>

        <div class="card-body p-4 p-md-5">
            <h5 class="text-center mb-4 text-white">Ubah Data Voucher: <span class="text-warning">{{ $promos['promo_code'] }}</span></h5>

            <form method="POST" action="{{ route('admin.promos.update', ['id' => $promos['id']])}}">
                @csrf
                @method('PUT')

                {{-- Kode Promo --}}
                <div class="mb-4">
                    <label for="promo_code" class="form-label fw-medium text-white">Kode Promo</label>
                    <div class="input-group">
                        <span class="input-group-text bg-secondary text-white border-0"><i class="fas fa-barcode"></i></span>
                        <input
                            type="text"
                            name="promo_code"
                            id="promo_code"
                            class="form-control form-control-lg bg-light text-dark @error('promo_code') is-invalid @enderror"
                            value="{{ old('promo_code', $promos['promo_code']) }}"
                            placeholder="Contoh: NONTONHEMAT"
                            style="text-transform: uppercase;"
                            required
                        >
                        @error('promo_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    {{-- Tipe Promo --}}
                    <div class="col-md-6">
                        <label for="type" class="form-label fw-medium text-white">Tipe Potongan</label>
                        <select class="form-select form-select-lg @error('type') is-invalid @enderror" id="type" name="type" required>
                            {{-- Pengecekan data lama (old) atau data dari database ($promos) --}}
                            <option value="percent" {{ old('type', $promos['type']) == 'percent' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="rupiah" {{ old('type', $promos['type']) == 'rupiah' ? 'selected' : '' }}>Nominal (Rp)</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jumlah Diskon --}}
                    <div class="col-md-6">
                        <label for="discount" class="form-label fw-medium text-white">Jumlah Diskon</label>
                        <input
                            type="number"
                            name="discount"
                            id="discount"
                            class="form-control form-control-lg @error('discount') is-invalid @enderror"
                            value="{{ old('discount', $promos['discount']) }}"
                            placeholder="Nilai diskon"
                            required
                        >
                        @error('discount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Aksi Tombol --}}
                <div class="d-flex justify-content-between pt-3 border-top border-secondary mt-4">
                    {{-- Tombol Batal --}}
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>

                    {{-- Tombol Simpan (Merah Aksen Bioskop) --}}
                    <button type="submit" class="btn btn-lg rounded-pill px-5 shadow-sm" style="background-color: #c0392b; color: white;">
                        <i class="fas fa-redo me-2"></i> Update Promo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
