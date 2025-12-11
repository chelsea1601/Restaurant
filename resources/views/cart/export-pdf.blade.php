<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran Konsolidasi</title>
    <style>
        /* Pengaturan Umum untuk Struk Cetak */
        body {
            font-family: 'Consolas', 'Courier New', monospace; /* Font monospasi untuk tampilan struk klasik */
            font-size: 10px; /* Ukuran font kecil untuk efisiensi kertas */
            width: 80mm; /* Lebar kertas termal umum */
            margin: 0 auto;
            padding: 10px 5px;
        }

        .receipt-container {
            width: 100%;
            margin: 0 auto;
        }

        /* Garis pemisah */
        .dashed-separator {
            border-top: 1px dashed #ff0000;
            margin: 5px 0;
        }

        /* Rata Tengah untuk Header */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        /* Detail Toko */
        .store-info h4 {
            font-size: 14px;
            font-weight: bold;
            margin: 5px 0;
        }

        /* Detail Transaksi & Item */
        .transaction-details, .item-list, .price-summary {
            font-size: 10px;
        }
        .row-flex {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        /* Total Akhir */
        .total-row {
            font-size: 12px;
            font-weight: bold;
            padding-top: 5px;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 9px;
        }
    </style>
</head>
<body>
    <div class="receipt-container">

        {{-- ==================== AGGREGASI DATA ==================== --}}
        @php
            $subtotal = 0;
            $totalTax = 0;
            $totalPromo = 0;
            $grandTotal = 0;
            $storeName = 'Nama Toko';
            $transactionId = 'N/A';
            $bookedDate = now();

            if (isset($carts) && is_iterable($carts)) {
                // Ambil info transaksi dari item pertama (asumsi semua item dalam 1 transaksi)
                $firstCart = collect($carts)->first();
                $storeName = $firstCart['order']['store']['name'] ?? 'Nama Toko';
                $transactionId = $firstCart['payment']['transaction_id'] ?? $firstCart['id'] ?? 'N/A';
                $bookedDate = \Carbon\Carbon::parse($firstCart['payment']['booked_date'] ?? now());

                // Hitung total keseluruhan
                foreach ($carts as $item) {
                    $quantity = $item['quantity'] ?? 1;
                    $price = $item['order']['price'] ?? 0;
                    $itemTotalPrice = $item['total_price'] ?? ($price * $quantity);

                    $subtotal += $itemTotalPrice;

                    // Asumsi total_price/subtotal sudah termasuk pajak dan diskon dihitung di akhir
                    // Jika total_price adalah harga final per item, ini akan menjadi subtotal
                }

                // Kita asumsikan perhitungan total menggunakan skema standar:
                $taxRate = 0.1;
                $totalTax = round($subtotal * $taxRate);
                // Hitung total discount sebagai jumlah diskon per item
                $totalDiscount = 0;
                foreach ($carts as $item) {
                    if (isset($item['promo_id']) && $item['promo_id']) {
                        $promo = \App\Models\Promo::find($item['promo_id']);
                        if ($promo) {
                            $discount = $promo->type == 'percent'
                                ? ($item['total_price'] * $promo->discount / 100)
                                : $promo->discount;
                            $totalDiscount += $discount;
                        }
                    }
                }

                $grandTotal = $subtotal + $totalTax - $totalDiscount;
            }
        @endphp

        {{-- ==================== HEADER TOKO ==================== --}}
        <div class="header store-info">
            <h4>{{ strtoupper($storeName) }}</h4>
            <div class="small">
                Alamat Toko di Sini, Kota<br>
                Tel: (021) 123456
            </div>
        </div>

        <hr class="dashed-separator">

        {{-- ==================== DETAIL TRANSAKSI ==================== --}}
        <div class="transaction-details">
            <div class="row-flex">
                <span>Tgl:</span>
                <span style="text-align: right;">{{ $bookedDate->format('d/m/Y H:i') }}</span>
            </div>
            <div class="row-flex">
                <span>No. Transaksi:</span>
                <span style="text-align: right;">{{ $transactionId }}</span>
            </div>
        </div>

        <hr class="dashed-separator">

        {{-- ==================== ITEM LIST ==================== --}}
        <div class="item-list">
            {{-- Judul Kolom --}}
            <div class="row-flex" style="font-weight: bold; margin-bottom: 5px;">
                <span style="width: 50%;">Menu</span>
                <span style="width: 15%; text-align: right;">Qty</span>
                <span style="width: 35%; text-align: right;">Total</span>
            </div>

            <hr class="dashed-separator">

            @if(isset($carts) && is_iterable($carts))
                @foreach ($carts as $item)
                    @php
                        $menuName = $item['order']['menu']['menu_name'] ?? 'Item Pesanan';
                        $quantity = $item['quantity'] ?? 1;
                        $price = $item['order']['price'] ?? 0;
                        $itemTotalPrice = $item['total_price'] ?? ($price * $quantity);
                    @endphp

                    {{-- Detail Item --}}
                    <div class="row-flex">
                        <span style="width: 50%;">{{ $menuName }}</span>
                        <span style="width: 15%; text-align: right;">{{ $quantity }}</span>
                        <span style="width: 35%; text-align: right;">{{ number_format($itemTotalPrice, 0, ',', '.') }}</span>
                    </div>
                    {{-- Detail Harga Satuan --}}
                    <div class="row-flex" style="font-size: 9px; margin-top: -2px; margin-bottom: 5px; color: #555;">
                        <span style="width: 50%;">@ Rp {{ number_format($price, 0, ',', '.') }}</span>
                        <span></span>
                        <span></span>
                    </div>
                @endforeach
            @else
                <div class="row-flex" style="text-align: center;">Data pesanan tidak ditemukan.</div>
            @endif

        </div>

        <hr class="dashed-separator">

        {{-- ==================== RINGKASAN HARGA ==================== --}}
        <div class="price-summary">

            <div class="row-flex">
                <span>Subtotal Item:</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <div class="row-flex">
                <span>Pajak (10%):</span>
                <span>Rp {{ number_format($totalTax, 0, ',', '.') }}</span>
            </div>

            @if ($totalDiscount > 0)
            <div class="row-flex" style="color: green;">
                <span>Diskon Promo:</span>
                <span>- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
            </div>
            @endif

            <hr class="dashed-separator">

            <div class="row-flex total-row">
                <span>TOTAL BAYAR:</span>
                <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
            </div>

        </div>

        <hr class="dashed-separator">

        {{-- ==================== FOOTER ==================== --}}
        <div class="footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Customer Service: 0812-xxxx-xxxx</p>
        </div>

    </div>
</body>
</html>
