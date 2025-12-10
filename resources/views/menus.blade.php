@extends('templates.app')

@section('content')

<style>
    :root {
        --primary-red: #E74C3C;
        --secondary-dark: #34495E;
        --light-bg: #F8F9FA;
    }

    .menu-header {
        background: var(--light-bg);
        padding: 60px 0;
        margin-bottom: 50px;
        border-bottom: 4px solid var(--primary-red);
    }
    .search-input-group {
        max-width: 700px;
    }
    .menu-card {
        transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94), box-shadow 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        background-color: white;
    }
    .menu-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15) !important;
    }
    .card-img-top-custom {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }
    .btn-order-primary {
        background-color: var(--primary-red);
        color: white;
        border-color: var(--primary-red);
        font-weight: 600;
        transition: background-color 0.3s, transform 0.2s;
    }
    .btn-order-primary:hover {
        background-color: #C0392B;
        transform: translateY(-1px);
    }
    .card-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #2ECC71;
        margin-bottom: 10px;
    }
</style>

<div class="menu-header" data-aos="fade-down">
    <div class="container">
        <h2 class="fw-bolder text-dark mb-2">
            <i class="fas fa-utensils me-2 text-danger"></i> Jelajahi Semua Menu Kami
        </h2>
        <p class="lead text-muted">Temukan hidangan favorit Anda dari seluruh menu yang tersedia.</p>
    </div>
</div>

<div class="container pb-5">

    <form class="row mb-5 justify-content-center" method="GET" action="" data-aos="fade-up" data-aos-delay="200">
        <div class="col-12 col-md-9 search-input-group">
            <div class="input-group shadow-lg rounded-pill overflow-hidden border border-2 border-danger">
                <input
                    type="text"
                    name="search_menu"
                    placeholder="Cari Nama Makanan, Ayam, Burger..."
                    class="form-control form-control-lg border-0 ps-4"
                    value="{{ request('search_menu') }}"
                >
                <button type="submit" class="btn btn-danger btn-lg px-4 fw-bold">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
        </div>
    </form>

    <h5 class="mb-4 fw-bold text-secondary" data-aos="fade-right">
        @if (request('search_menu'))
            <i class="fas fa-tag me-2"></i> Hasil Pencarian untuk: <span class="text-danger">"{{ request('search_menu') }}"</span>
        @else
            <i class="fas fa-list-alt me-2"></i> Seluruh Makanan Yang Ready
        @endif
    </h5>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-start">

        @forelse ($menus as $index => $item )
            <div class="col" data-aos="fade-up" data-aos-delay="{{ 100 * $index }}">
                <div class="card shadow-sm h-100 menu-card">

                    <img
                        src="{{ asset('storage/' . $item['poster']) }}"
                        class="card-img-top-custom"
                        alt="{{ $item['menu_name'] }}"
                    >

                    <div class="card-body d-flex flex-column p-3">
                        <h5 class="card-title fw-bolder text-dark mb-2">
                            {{ $item['menu_name'] }}
                        </h5>

                        <a href="{{ route('orders.detail', $item['id']) }}" class="btn btn-order-primary mt-auto rounded-pill fw-bold">
                            <i class="fa-solid fa-cart-shopping me-2"></i>
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5" data-aos="zoom-in">
                <i class="far fa-sad-tear fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Maaf, tidak ada menu yang ditemukan.</h4>
                <p class="text-secondary">Coba kata kunci pencarian yang lain atau cek kembali ketersediaan menu.</p>
            </div>
        @endforelse

    </div>
</div>
@endsection
