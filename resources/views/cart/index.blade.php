@extends('templates.app')

@section('content')
<div class="container my-5">

    {{-- Notifikasi --}}
    @if (Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert" id="success-alert">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (Session::get('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert" id="error-alert">
            {{ Session::get('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h2 class="fw-bolder text-dark mb-4 border-bottom pb-2">Keranjang Belanja</h2>

    @if ($carts->isNotEmpty())
        <div class="row g-4">

            {{-- Kolom Kiri (Order List) --}}
            <div class="col-lg-7">
                <h5 class="fw-bold text-dark mb-3">Toko: {{ $carts->first()->order->store->name ?? 'Nama Toko' }}</h5>

                {{-- Loop Item Keranjang --}}
                @foreach ($carts as $cart)
                    @php
                        // Jalur data yang diminta user (TIDAK DIUBAH)
                        $menu = $cart->order->menu;
                        $store = $cart->order->store;
                        $price = $cart->order->price ?? 0;
                        $total_item = $price * $cart->quantity;
                    @endphp

                    {{-- Item Card: Modern, Clean, Minimalist --}}
                    <div class="card mb-3 p-3 border-0 shadow-sm rounded-4 bg-white transition-all duration-300" style="transition: box-shadow 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.15)'" onmouseout="this.style.boxShadow='0 2px 4px rgba(0,0,0,0.1)'">
                        <div class="d-flex align-items-center">

                            {{-- Poster Menu --}}
                            <div style="width: 70px; height: 90px; min-width: 70px;" class="me-4 rounded-3 overflow-hidden shadow-sm">
                                <img
                                    src="{{ asset('storage/' . ($menu->poster ?? '')) }}"
                                    alt="{{ $menu->menu_name ?? 'Menu' }}"
                                    class="w-100 h-100 object-fit-cover"
                                    onerror="this.onerror=null;this.src='https://placehold.co/70x90/2C3E50/ffffff?text=MENU'">
                            </div>

                            {{-- Detail Menu --}}
                            <div class="flex-grow-1 me-3">
                                <h6 class="fw-bold text-dark mb-1">{{ $menu->menu_name ?? 'Nama Menu' }}</h6>
                                <p class="text-muted small mb-1">{{ $menu->menu_description ?? 'Tidak ada deskripsi' }}</p>

                                <span class="badge bg-light text-secondary fw-normal border">
                                    <i class="fas fa-store me-1"></i> {{ $store->name ?? 'Toko Tidak Diketahui' }}
                                </span>

                                {{-- Harga Item --}}
                                <div class="mt-2">
                                    <small class="text-success fw-bold">Rp {{ number_format($price, 0, ',', '.') }} / item</small>
                                </div>
                            </div>

                            {{-- Aksi Quantity & Harga Total --}}
                            <div class="d-flex flex-column align-items-end ms-auto">
                                <span class="fw-bold text-danger mb-2 text-md">
                                    Total: Rp {{ number_format($total_item, 0, ',', '.') }}
                                </span>

                                {{-- Tombol Aksi Keranjang (Grouped & Integrated) --}}
                                <div class="btn-group btn-group-sm mb-2" role="group">

                                    {{-- Tombol - (decrement) --}}
                                    <form action="{{ route('carts.decrement', $cart->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-outline-primary rounded-start-pill" @if($cart->quantity <= 1) disabled @endif style="transition: all 0.2s;" onmouseover="this.style.backgroundColor='#007bff'; this.style.color='white';" onmouseout="this.style.backgroundColor=''; this.style.color='';">
                                            <i class="fas fa-minus fa-xs"></i>
                                        </button>
                                    </form>

                                    {{-- Tampilkan quantity saat ini --}}
                                    <input type="text" class="form-control text-center fw-bold px-0 bg-light border-primary" value="{{ $cart->quantity }}" readonly style="max-width: 50px; border-radius: 0; border-left: none; border-right: none;">

                                    {{-- Tombol + (increment) --}}
                                    <form action="{{ route('carts.increment', $cart->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-outline-primary rounded-end-pill" style="transition: all 0.2s;" onmouseover="this.style.backgroundColor='#007bff'; this.style.color='white';" onmouseout="this.style.backgroundColor=''; this.style.color='';">
                                            <i class="fas fa-plus fa-xs"></i>
                                        </button>
                                    </form>
                                </div>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('carts.destroy', $cart->id) }}" method="POST" class="mt-1">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0 fw-normal" title="Hapus Item" style="text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#dc3545'; this.style.textDecoration='underline';" onmouseout="this.style.color=''; this.style.textDecoration='';">
                                        <small><i class="fas fa-trash-alt me-1"></i> Hapus</small>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Kolom Kanan (Payment Detail) --}}
            <div class="col-lg-5">
                <div class="sticky-top" style="top: 20px;">
                    <div class="card p-4 border-0 shadow-lg bg-light rounded-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                        <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark">Ringkasan Pembayaran</h5>

                        {{-- Perhitungan Total --}}
                        @php
                            // Menggunakan jalur akses data asli user untuk subtotal
                            $subtotal = $carts->sum(function($cart) { return ($cart->order->price ?? 0) * $cart->quantity; });
                            $taxRate = 0.10;
                            $tax = $subtotal * $taxRate;
                            $total = $subtotal + $tax;
                        @endphp

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Subtotal ({{ $carts->count() }} Item)</span>
                                <span class="fw-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Pajak (10%)</span>
                                <span class="fw-medium">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>

                            <hr class="my-3">

                            {{-- SELECT PROMO --}}
                            <div class="mb-4">
                                <label for="promo_id" class="form-label fw-bold text-dark"><i class="fas fa-tag me-1 text-primary"></i> Pilih Kode Promo</label>
                                <select name="promo_id" class="form-select ...">
                                    <option value="" selected>Tidak ada promo</option>
                                    @foreach ($promos as $promo)
                                        <option value="{{ $promo['id'] }}">{{ $promo['promo_code'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- Hapus hidden input dan JavaScript --}}


                            {{-- AKHIR SELECT PROMO --}}

                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold text-dark">Total Pembayaran</h5>
                                <h4 class="text-success fw-bolder">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                            </div>
                        </div>

                        {{-- Tombol Checkout --}}
                        <form action="{{ route('carts.checkout') }}" method="POST">
                            @csrf
                            {{-- Di dalam form --}}
                            <input type="hidden" name="cart_id" value="{{ $carts->first()->id ?? null }}">
                            <input type="hidden" name="promo_id" id="promo_id_hidden" value="">
                            <button type="submit" class="btn w-100 py-3 mt-3 fw-bold rounded-pill shadow-sm" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border: none; color: white; transition: all 0.3s;" onmouseover="this.style.transform='scale(1.02)'; this.style.boxShadow='0 4px 12px rgba(40, 167, 69, 0.3)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='';">
                                Bayar Sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 bg-white rounded-4 shadow-lg border border-warning">
            <i class="fas fa-shopping-basket fa-4x text-warning mb-3"></i>
            <h4 class="text-gray-700 fw-bold mt-3">Keranjang Belanja Anda Kosong.</h4>
            <p class="text-muted">Tambahkan menu favorit Anda untuk memulai pesanan.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3 rounded-pill px-4 py-2" style="transition: all 0.2s;" onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">Mulai Belanja Sekarang</a>
        </div>
    @endif
</div>

{{-- JavaScript untuk Auto-Dismiss Notifikasi --}}
<script>
    setTimeout(function() {
        var successAlert = document.getElementById('success-alert');
        var errorAlert = document.getElementById('error-alert');
        if (successAlert) successAlert.style.display = 'none';
        if (errorAlert) errorAlert.style.display = 'none';
    }, 5000);

    let promoId = null;
    function selectPromo(){
        promoId = $("#promo_id").val();
        $("#promo_id_hidden").val(promoId);
        console.log(promoId);
    }
</script>
@endsection
