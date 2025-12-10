@extends('templates.app')

@section('content')
<div class="container my-5">
    {{-- Main Card Container --}}
    <div class="card shadow-lg mx-auto" style="max-width: 600px; border-radius: 1rem;">
        {{-- Header dengan warna tema restoran (Merah Maroon/Deep Red) --}}
        <div class="card-header text-white text-center py-4" style="background-color: #A00000; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h4 class="mb-0 fw-bold">
                <i class="fas fa-utensils me-3"></i> Daftarkan Store
            </h4>
        </div>

        <div class="card-body p-4 p-md-5">

            <form method="POST" action="{{ route('admin.stores.store')}}">
                @csrf

                {{-- Input Nama Store --}}
                <div class="mb-4">
                    <label for="name" class="form-label fw-medium text-dark">Nama Store</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Input Lokasi/Alamat --}}
                <div class="mb-4">
                    <label for="location" class="form-label fw-medium text-dark">Alamat Store</label>
                    <textarea
                        name="location"
                        id="location"
                        rows="4"
                        class="form-control @error('location') is-invalid @enderror"
                        required
                    >{{ old('location') }}</textarea>
                    @error('location')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Aksi Tombol --}}
                <div class="d-flex justify-content-between pt-3">
                    {{-- Tombol Kembali --}}
                    <a href="{{ route('admin.stores.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    {{-- Tombol utama menggunakan tema merah (danger) --}}
                    <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 shadow-sm">
                        <i class="fas fa-save me-2"></i> Simpan Data Store
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
