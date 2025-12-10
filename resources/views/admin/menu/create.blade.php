@extends('templates.app')

@section('content')
<div class="container my-5">
    {{-- Main Card Container --}}
    <div class="card shadow-lg mx-auto" style="max-width: 800px; border-radius: 1rem;">

        {{-- Header dengan tema Restoran (Merah) --}}
        <div class="card-header text-white text-center py-4" style="background-color: #A00000; border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <h4 class="mb-0 fw-bold">
                <i class="fas fa-utensils me-3"></i> Tambah Menu Baru
            </h4>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-4 mb-4">
                    {{-- Nama Makanan --}}
                    <div class="col-md-6">
                        <label for="menu_name" class="form-label fw-medium text-dark">Nama Menu/Makanan</label>
                        <input
                            type="text"
                            name="menu_name"
                            id="menu_name"
                            class="form-control form-control-lg @error('menu_name') is-invalid @enderror"
                            value="{{ old('menu_name') }}"
                            required
                        >
                        @error('menu_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Menu Type --}}
                    <div class="col-md-6">
                        <label for="menu_type" class="form-label fw-medium text-dark">Kategori Menu</label>
                        <select
                            name="menu_type"
                            id="menu_type"
                            class="form-select form-select-lg @error('menu_type') is-invalid @enderror"
                            required
                        >
                            <option value="" disabled selected>Pilih Kategori...</option>
                            <option value="Makanan" {{ old('menu_type') == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="Minuman" {{ old('menu_type') == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                        </select>
                        @error('menu_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi Menu --}}
                <div class="mb-4">
                    <label for="menu_description" class="form-label fw-medium text-dark">Deskripsi Menu</label>
                    <textarea
                        name="menu_description"
                        id="menu_description"
                        rows="4"
                        class="form-control @error('menu_description') is-invalid @enderror"
                        required
                    >{{ old('menu_description') }}</textarea>
                    @error('menu_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Poster/Gambar Menu --}}
                <div class="mb-4">
                    <label for="poster" class="form-label fw-medium text-dark">Foto Menu (Poster)</label>
                    <input
                        type="file"
                        name="poster"
                        id="poster"
                        class="form-control form-control-lg @error('poster') is-invalid @enderror"
                        accept="image/*"
                        required
                    >
                    <div class="form-text text-muted">Format: JPG, PNG, JPEG.</div>
                    @error('poster')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-between pt-3 border-top mt-4">
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-danger btn-lg rounded-pill px-5 shadow-sm">
                        <i class="fas fa-plus-circle me-2"></i> Tambah Menu
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
