@extends('templates.app')

@section('content')

<style>
    /* --- Tema Terang: Bersih & Modern dengan Aksen Merah Cerah --- */
    :root {
        --bg-main: #f5f7fa;        /* Latar Belakang Sangat Terang */
        --card-bg: #ffffff;        /* Latar Belakang Komponen/Card */
        --accent-red-vibrant: #e55039; /* Merah Cerah/Vibrant */
        --success-active: #2ecc71; /* Warna Harga/Sukses (Hijau) */
        --text-dark: #2c3e50;      /* Teks Utama Gelap */
        --text-secondary: #7f8c8d; /* Teks Sekunder/Muted */
    }

    body {
        background-color: var(--bg-main) !important;
        color: var(--text-dark);
    }

    /* Gaya Card Detail Toko */
    .store-detail-card {
        background-color: var(--card-bg);
        border: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        border-radius: 1rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .store-detail-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }
    .store-icon {
        color: var(--accent-red-vibrant); /* Ikon Toko Merah Cerah */
        font-size: 1.8rem;
    }
    .location-icon {
        color: var(--text-secondary);
    }
    .slot-time {
        color: var(--success-active);
        font-weight: bold;
    }

    /* Gaya Card Detail Menu */
    .menu-detail-card {
        background-color: var(--card-bg);
        border: 1px solid #e0e0e0;
        border-radius: 1rem;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        padding: 1.5rem !important;
    }

    /* Fokus pada Image agar menonjol */
    .menu-image-container {
        width: 120px;
        height: 120px;
        min-width: 120px;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); /* Shadow yang jelas */
        border: 3px solid var(--accent-red-vibrant); /* Border merah cerah */
    }
    .menu-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .menu-image-container:hover .menu-image {
        transform: scale(1.05);
    }

    .menu-name {
        color: var(--accent-red-vibrant); /* Nama menu merah cerah */
        font-weight: 700;
        font-size: 1.5rem;
    }

    /* Fixed Bottom Footer */
    .fixed-bottom-bar {
        background-color: var(--card-bg);
        border-top: 3px solid var(--accent-red-vibrant);
        z-index: 1050;
    }

    .checkout-button {
        background-color: var(--accent-red-vibrant) !important;
        border-color: var(--accent-red-vibrant) !important;
        color: white;
        transition: background-color 0.2s ease;
    }
    .checkout-button:hover {
        background-color: #c0392b !important; /* Sedikit lebih gelap saat hover */
    }
</style>

<div class="container my-5">

    {{-- Section: Detail Toko & Waktu Pesanan --}}
    <div class="card p-4 mb-4 store-detail-card">
        <div class="card-body p-0">
            <h2 class="fw-bolder mb-1 d-flex align-items-center text-dark">
                <i class="fas fa-store-alt store-icon me-3"></i>
                {{ $order->store->name ?? 'Nama Restoran' }}
            </h2>

            <p class="d-flex align-items-center mb-4 text-secondary">
                <i class="fas fa-map-marker-alt location-icon me-2 text-sm"></i>
                {{ $order->store->location ?? 'Lokasi Restoran' }}
            </p>

            <div class="row text-center border-top pt-3 border-light">
                <div class="col-6 border-end border-light">
                    <small class="text-secondary d-block font-semibold">Slot Pesanan</small>
                    <b class="fs-5 slot-time">{{ \Carbon\Carbon::parse($order->schedule_time ?? now())->format('H:i') }}</b>
                </div>
                <div class="col-6">
                    <small class="text-secondary d-block font-semibold">Tanggal</small>
                    <b class="text-dark fs-5">{{ \Carbon\Carbon::parse($order->schedule_time ?? now())->format('d F Y') }}</b>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- START FORM: Semua data yang diperlukan dikirim di sini --}}
    <form action="{{ route('carts.store') }}" method="POST">
        @csrf

        <h5 class="fw-bold mb-3 mt-4 text-dark">Detail Menu yang Dipilih</h5>

        {{-- Section: Detail Menu Item yang Dipilih ($menu) --}}
        <div id="menu-item-details" class="menu-detail-card mb-5">
            <div class="d-flex mb-4">
                {{-- Gambar Menu (Ditekankan dengan border merah cerah) --}}
                <div class="menu-image-container me-4">
                    <img
                        src="{{ asset('storage/' . ($order->menu->poster ?? '')) }}"
                        alt="{{ $order->menu->menu_name ?? 'Menu' }}"
                        class="menu-image"
                        onerror="this.onerror=null;this.src='https://placehold.co/120x120/e55039/ffffff?text=MENU'">
                </div>

                <div class="flex-grow-1">
                    <h3 class="menu-name mb-1">{{ $order->menu->menu_name ?? 'Nama Menu' }}</h3>
                    <p class="text-secondary text-sm line-clamp-3">{{ $order->menu->menu_description ?? 'Deskripsi singkat menu makanan atau minuman ini.' }}</p>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4 border-top pt-3 border-light">

                {{-- Harga Satuan --}}
                <div class="text-lg fw-bold text-success-active">
                    Harga: Rp {{ number_format($order->price ?? 0, 0, ',', '.') }}
                </div>

                {{-- Kuantitas --}}
                <div class="text-lg text-dark">
                    Jumlah: <span class="fw-bold">1</span>
                </div>
            </div>

            {{-- Input tersembunyi untuk data yang akan disubmit --}}
            <input type="hidden" name="menu_id" value="{{ $order->menu->id ?? 'null' }}">
            <input type="hidden" name="store_id" value="{{ $order->store->id ?? 'null' }}">
            <input type="hidden" name="price" value="{{ $order->price ?? 0 }}">
            <input type="hidden" name="quantity" value="1">

            {{-- Tambahkan input hidden untuk field yang diperlukan controller --}}
            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
            <input type="hidden" name="order_id" value="{{ $order->id }}">
            <input type="hidden" name="promo_id" value="{{ $order->promo_id ?? null }}">
        </div>
        {{-- END FORM FIELD --}}

        {{-- Jarak untuk Fixed Footer --}}
        <div style="height: 120px;"></div>

        {{-- Fixed Bottom Footer (Checkout Bar) --}}
        <div class="fixed-bottom p-0 shadow-2xl fixed-bottom-bar">
            <div class="row m-0">
                {{-- Total Harga --}}
                <div class="col-12 text-center p-3 border-bottom border-light">
                    <small class="text-secondary d-block font-medium">Total Harga</small>
                    <b class="text-success fs-4 fw-bold">Rp {{ number_format($order->price ?? 0, 0, ',', '.') }}</b>
                </div>
            </div>

            {{-- Tombol Submit Form (Merah Cerah) --}}
            <button
                type="submit"
                class="btn w-100 py-3 rounded-0 fw-bold fs-5 checkout-button text-uppercase"
            >
                <i class="fas fa-shopping-cart me-2"></i> Tambah ke Keranjang
            </button>
        </div>
    </form>
    {{-- END FORM --}}
</div>
@endsection
