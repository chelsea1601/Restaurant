@extends('templates.app')

@section('content')
<div class="container py-5">

    <a href="{{ route('home.menus.all') }}" class="btn btn-sm btn-secondary mb-4" data-aos="fade-right">
        Kembali
    </a>

    <div class="card shadow-sm border-0" data-aos="zoom-in">
        <div class="card-body">

            <div class="d-flex align-items-center mb-4 border-bottom pb-3">

                <img
                    src="{{ asset('storage/' . ($menu['poster'] ?? 'placeholder.jpg')) }}"
                    alt="{{ $menu['menu_name'] ?? 'Menu' }}"
                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;"
                    class="me-4"
                    data-aos="fade-right"
                >

                <div data-aos="fade-left" data-aos-delay="200">
                    <h1 class="card-title mb-0">{{ $menu['menu_name'] ?? 'Nama Menu Tidak Ada' }}</h1>
                    <p class="text-muted">{{ $menu['menu_type'] ?? 'Tipe: -'}}</p>
                </div>
            </div>

            <h4 class="mb-3 text-danger" data-aos="fade-up" data-aos-delay="300">Deskripsi</h4>
            <p class="text-secondary mb-4" data-aos="fade-up" data-aos-delay="400">
                {{ $menu['menu_description'] ?? 'Tidak ada deskripsi rinci.'}}
            </p>

            <h4 class="mb-3 text-warning" data-aos="fade-up" data-aos-delay="500">Rating</h4>
            <p class="mb-4" data-aos="fade-up" data-aos-delay="600">
                <span class="fw-bold">9.5/10</span> (7.672 Ulasan)
            </p>

            <button class="btn btn-sm btn-outline-danger" data-aos="zoom-in" data-aos-delay="700">
                <i class="fas fa-heart me-1"></i> Favorit
            </button>

        </div>
    </div>

    <hr class="my-5" data-aos="fade-up">

    <h3 class="mb-4 text-primary">Toko yang Menyediakan</h3>

    <div class="list-group">
        @forelse ($menu['order'] as $index => $order)
            <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center mb-2"
                 data-aos="fade-up" data-aos-delay="{{ 100 * $index }}">

                <div>
                    <h5 class="mb-1 text-dark">{{ $order['store']['name'] ?? 'Toko Tidak Diketahui' }}</h5>

                    <small class="text-muted d-block mb-2">
                        <i class="fas fa-map-marker-alt me-1"></i> {{ $order['store']['location'] ?? 'Lokasi tidak tersedia'}}
                    </small>

                    <span class="fw-bold me-2 text-danger">Harga Transaksi:</span>
                    <span class="fw-bold text-success fs-5">
                        Rp{{ number_format($order['price'] ?? 0, 0, ',', '.') }}
                    </span>
                </div>

                <a href="#" class="btn btn-sm btn-success" onclick="navigateToDetails(event, '{{ $order['id'] }}', '{{ $order['store']['id'] ?? $order['store_id'] }}')">
                Pesan</a>
            </div>
        @empty
            <div class="alert alert-warning text-center" data-aos="zoom-in">
                <i class="fas fa-exclamation-triangle me-2"></i> Menu tidak tersedia di outlet manapun.
            </div>
        @endforelse
    </div>

</div>

<div class="fixed-bottom bg-dark text-white text-center py-3" data-aos-anchor-placement="bottom-bottom">
    <a href="#" class="btn btn-danger btn-lg rounded-pill" style="width: 80%;">
        <i class="fa-solid fa-shopping-basket me-2"></i>
        PESAN SEKARANG
    </a>
</div>

@endsection

@push('script')
    <script>
        /**
         * Fungsi ini dipanggil ketika tombol "Pesan Sekarang" diklik.
         * Ini memastikan URL dibuat dengan benar dan navigasi dipaksa.
         * @param {Event} event - Event klik DOM.
         * @param {string|number} orderId - ID dari Order yang dipilih.
         * @param {string|number} storeId - ID dari Store yang terkait.
         */
        function navigateToDetails(event, orderId, storeId) {
            // 1. Mencegah aksi default dari href="#" agar navigasi dikontrol oleh JS
            event.preventDefault();

            let url = "{{ route('showDetails', ['orderId' => ':orderId']) }}"
                .replace(':orderId', orderId)

            console.log("Navigating to URL:", url);

            // 3. Memaksa navigasi ke URL yang sudah dibentuk
            window.location.href = url;
        }
    </script>
@endpush
