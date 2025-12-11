@extends('templates.app')

@section('content')
<div class="container my-5">
{{-- Container Utama: Kartu Pembayaran Terpusat --}}
<div class="card shadow-lg border-0 mx-auto" style="max-width: 450px; border-radius: 1.5rem;">
<div class="card-body p-4 p-md-5">

        <h4 class="text-center fw-bold text-primary mb-4">Selesaikan Pembayaran</h4>

        {{-- QR Code Section --}}
        <div class="text-center mb-4 p-3 bg-light rounded-4">
            {{-- Menggunakan Storage::url dan pengecekan $payment --}}
            <img src="{{ isset($payment->qrcode) ? Storage::url($payment->qrcode) : 'https://placehold.co/200x200/28A745/ffffff?text=QR+Code' }}"
                 alt="QR Code"
                 class="img-fluid border border-3 border-success p-2 rounded-3 shadow-sm"
                 style="max-width: 200px; aspect-ratio: 1/1;">
            <p class="text-muted small mt-3 mb-0">Scan QR di atas dengan aplikasi pembayaran Anda.</p>
        </div>

        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Detail Pesanan</h6>

        {{-- Daftar Item Pesanan --}}
        @if($orderItems && $orderItems->isNotEmpty())
            <div class="list-group list-group-flush mb-3">
                @foreach($orderItems as $item)
                    @php
                        // Asumsi struktur relasi: $item->order->menu
                        $menu = $item->order->menu ?? null;
                        $quantity = $item->quantity ?? 1;
                        $price = $item->order->price ?? 0;
                        $total_item = $price * $quantity;
                    @endphp
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent border-light-subtle">
                        <div class="text-dark">
                            <span class="fw-bold me-2">{{ $quantity }}x</span>
                            {{ $menu->menu_name ?? 'Menu Tidak Dikenal' }}
                        </div>
                        <span class="fw-medium text-dark">Rp {{ number_format($total_item, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Perhitungan Summary --}}
            @php
                $subtotal = $orderItems->sum('total_price'); // Gunakan total_price dari cart
                $tax = $subtotal * 0.1;
                $total = $payment->total_amount ?? ($subtotal + $tax - $totalDiscount);
            @endphp

            <h6 class="fw-bold mt-4 mb-3 text-dark border-bottom pb-2">Ringkasan Biaya</h6>

            {{-- Ringkasan Biaya (Tabel dengan Padding) --}}
            <div class="text-secondary small">
                <div class="d-flex justify-content-between mb-1">
                    <span>Subtotal ({{ $orderItems->count() }} Item)</span>
                    <span class="fw-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Pajak (10%)</span>
                    <span class="fw-medium">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Diskon Promo</span>
                    <span class="fw-medium text-success">- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
                </div>
            </div>

            <hr class="my-3 border-light-subtle">

            {{-- Total Akhir --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bolder text-dark mb-0">TOTAL</h5>
                <h4 class="text-success fw-bolder mb-0">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</h4>
            </div>

            {{-- Tombol Aksi --}}
            {{-- <form action="{{ route('payments.status', $payment->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm">
                    <i class="fas fa-check-circle me-2"></i> Sudah Dibayar (Konfirmasi)
                </button>
            </form> --}}

            <a href="{{ route('carts.index') }}" class="btn btn-outline-secondary w-100 mt-2 rounded-pill small">
                <i class="fas fa-arrow-left me-2"></i> Batalkan Pesanan
            </a>
            <a href="{{ route('carts.export_pdf', $payment->id) }}" class="btn btn-outline-secondary w-100 mt-2 rounded-pill small">
                 Unduh Struk <i class="fas fa-receipt ms-2"></i>
            </a>

        @else
            <div class="alert alert-warning text-center rounded-3">
                <i class="fas fa-exclamation-triangle me-2"></i> Data pesanan tidak ditemukan.
            </div>
        @endif

    </div>
</div>


</div>
@endsection
