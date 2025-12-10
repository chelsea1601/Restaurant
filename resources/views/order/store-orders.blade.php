@extends('templates.app')

@section('content')
    <div class="container my-5 card">
        <div class="card-body">

            {{-- Pastikan $orders tidak kosong sebelum mengakses index 0 --}}
            @if ($orders->isNotEmpty())
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-location-dot me-3 text-danger"></i>
                    <h5 class="mb-0 fw-bold">{{ $orders[0]['store']['location'] ?? 'Lokasi Toko' }}</h5>
                </div>
            @else
                <div class="alert alert-warning" role="alert">
                    Tidak ada pesanan aktif ditemukan.
                </div>
            @endif

            <hr>

            @foreach ($orders as $order)
                {{-- Gunakan ID order yang sebenarnya untuk tombol --}}
                <div class="my-4 p-3 border rounded shadow-sm bg-light">
                    <div class="d-flex">

                        {{-- Poster Menu --}}
                        <div style="width: 100px; height: 130px; min-width: 100px;" class="me-4 rounded overflow-hidden">
                            <img
                                src="{{ asset('storage/' . ($order['menu']['poster'] ?? '')) }}"
                                alt="{{ $order['menu']['menu_name'] ?? 'Menu' }}"
                                class="w-100 h-100 object-fit-cover"
                                onerror="this.onerror=null;this.src='https://placehold.co/100x130/E74C3C/ffffff?text=Menu'">
                        </div>

                        {{-- Detail Menu --}}
                        <div class="flex-grow-1">
                            <h5 class="fw-bold text-dark mb-1">{{ $order['menu']['menu_name'] ?? 'Nama Menu' }}</h5>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-secondary p-0" style="width: 100px;"><b>Deskripsi</b></td>
                                    <td class="px-2 py-0">:</td>
                                    <td class="p-0">{{ $order['menu']['menu_description'] ?? 'Tidak ada deskripsi' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-secondary p-0"><b>Harga Item</b></td>
                                    <td class="px-2 py-0">:</td>
                                    <td class="p-0 fw-bold text-danger">
                                        Rp {{ number_format($order['price'] ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </table>

                            <div class="mt-3">
                                <h6 class="mb-1 text-dark fw-bold">{{ $order['store']['name'] ?? 'Toko Tidak Diketahui' }}</h6>
                                <small class="text-muted d-block">
                                    <i class="fas fa-map-marker-alt me-1"></i> {{ $order['store']['location'] ?? 'Lokasi tidak tersedia'}}
                                </small>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Pesan (Sekarang memanggil fungsi yang benar) --}}
                    <div class="d-flex justify-content-end mt-3 border-top pt-3">
                        {{-- PENTING: Panggil fungsi JS dan kirim ID order dan ID store --}}
                        <a
                            href="#"
                            class="btn btn-sm btn-danger rounded-pill px-4 fw-bold"
                            onclick="navigateToDetails(event, '{{ $order['id'] }}')">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
                <hr>
            @endforeach
        </div>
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
        function navigateToDetails(event, orderId) {
            // 1. Mencegah aksi default dari href="#" agar navigasi dikontrol oleh JS
            event.preventDefault();

            // 2. Membangun URL dengan route() Laravel (menggunakan format Blade)
            // Pastikan nama parameter di route('showDetails', [..]) sesuai dengan web.php Anda.
            // Variabel ':orderId' dan ':storeId' akan diganti dengan nilai yang benar.
            let url = "{{ route('showDetails', ['orderId' => ':orderId']) }}"
                .replace(':orderId', orderId)

            console.log("Navigating to URL:", url);

            // 3. Memaksa navigasi ke URL yang sudah dibentuk
            window.location.href = url;
        }

        // Fungsi lama (selectedStore) tidak diperlukan lagi, ganti dengan navigateToDetails
        // let selectedOrderId = null; // Tidak digunakan lagi
        // let selectedStoreIndex = null; // Tidak digunakan lagi
        // let lastClicked = null; // Tidak digunakan lagi

        // function selectedStore(OrderId, StoreIndex, el) {
        //     // ... fungsi lama yang bermasalah ...
        // }
    </script>
@endpush
