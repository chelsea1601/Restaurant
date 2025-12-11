<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Auth;
use App\Models\Promo;
use App\Models\Payment;
use QrCode;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class CartController extends Controller
{
    // Ambil semua cart user yang login, sambil bawa data order (menu). Ambil promo yang aktif. Kirim ke view cart.index buat ditampilin.
    public function index()
    {
    // Filter carts berdasarkan user login
    $carts = Cart::with('order')->where('user_id', Auth::id())->get();
    $promos = Promo::where('actived', 1)->get();
    // Jika perlu orders, filter juga: $orders = Order::where('user_id', Auth::id())->get();
    return view('cart.index', compact('carts', 'promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
     {
         $request->validate([
             'user_id' => 'required',
             'order_id' => 'required',
             'promo_id' => 'nullable',
             'quantity' => 'required',
         ]);

         // Cari order sesuai id. Jika tidak ada, balik dengan error.
         $order = Order::find($request->order_id);
         if (!$order) {
             return redirect()->back()->with('error', 'Order tidak ditemukan.');
         }

         // Hitung total harga: harga menu x quantity.
         $totalPrice = ($order->price ?? 0) * $request->quantity;

         // Cek kalau cart udah ada (same user & order), update quantity & total_price. Kalau belum, buat baru. Redirect ke index dengan pesan sukses.
         $existingCart = Cart::where('user_id', $request->user_id)
                    ->where('order_id', $request->order_id)
                    ->first();
if ($existingCart) {
    $existingCart->update([
        'quantity' => $existingCart->quantity + $request->quantity,
        'total_price' => $existingCart->total_price + $totalPrice,
    ]);
    $message = 'Quantity diperbarui!';
} else {
    Cart::create([
        'user_id' => $request->user_id,
        'order_id' => $request->order_id,
        'promo_id' => $request->promo_id,
        'quantity' => $request->quantity,
        'total_price' => $totalPrice,
        'date' => now(),
        'actived' => 1,
    ]);
    $message = 'Item ditambahkan!';
         }

         // Hapus dd() jika sudah tidak perlu
         // dd($request->all());

         return redirect()->route('carts.index')->with('success', $message);
    }

    public function increment(Cart $cart)
    {
        $cart->update(['quantity' => $cart->quantity + 1]);
        // Update total_price juga jika perlu
        $order = $cart->order;
        $cart->update(['total_price' => ($order->price ?? 0) * $cart->quantity]);
        return redirect()->back()->with('success', 'Quantity ditambah!');
    }

    public function decrement(Cart $cart)
    {
        if ($cart->quantity > 1) {
            $cart->update(['quantity' => $cart->quantity - 1]);
            // Update total_price juga
            $order = $cart->order;
            $cart->update(['total_price' => ($order->price ?? 0) * $cart->quantity]);
            return redirect()->back()->with('success', 'Quantity dikurangi!');
        } else {
            return redirect()->back()->with('error', 'Quantity minimal 1!');
        }
    }

    public function checkout(Request $request)
{
    $carts = Cart::with('order')->where('user_id', Auth::id())->get();
    if ($carts->isEmpty()) {
        return redirect()->back()->with('error', 'Keranjang kosong!');
    }

    // Hitung subtotal dari total_price cart
    $subtotal = $carts->sum('total_price');
    $tax = $subtotal * 0.10;
    $subtotalWithTax = $subtotal + $tax;

    // Hitung discount mirip createQrcode
    $discount = 0;
    if ($request->promo_id && $request->promo_id != '') {
        $promo = Promo::find($request->promo_id);
        if ($promo) {
            $discount = $promo->type == 'percent'
                ? ($subtotalWithTax * $promo->discount / 100)
                : $promo->discount;
        } else {
            return redirect()->back()->with('error', 'Promo tidak valid.');
        }
    }

    $total = max(0, round($subtotalWithTax - $discount));

    // Generate QR mirip createQrcode
    $kodeQr = 'PAYMENT-' . Auth::id() . '-' . time();
    $qrcode = QrCode::format('svg')->size(300)->margin(2)->generate($kodeQr);
    $filename = $kodeQr . '.svg';
    $folder = 'qrcode/' . $filename;
    Storage::disk('public')->put($folder, $qrcode);

    // Buat Payment mirip TicketPayment
    $payment = Payment::create([
        'user_id'        => Auth::id(),
        'cart_id'        => $carts->first()->id,
        'total_amount'   => $total,
        'promo_discount' => $discount,
        'qrcode'         => $folder,
        'status'         => 'process',
        'booked_date'    => now(),
    ]);

    // Update promo_id pada carts jika ada promo (mirip update ticket)
    if ($request->promo_id && $request->promo_id != '') {
        foreach ($carts as $cart) {
            $cart->update(['promo_id' => $request->promo_id]);
        }
    }

    session(['checkout_carts' => $carts]);

    // Redirect ke payment page (bukan return JSON)
    return redirect()->route('carts.payment', ['payment_id' => $payment->id])->with('success', 'Pesanan berhasil di-checkout. Lanjut ke pembayaran!');
}


    public function chart(){
        // Ambil data tanggal untuk sumbu x dan jumlah pembayaran untuk sumbu y
        $payments = Payment::where('status', 'process') // Asumsikan status 'paid' untuk yang sudah dibayar
            ->get()
            ->groupBy(function($payment){
                // Group by tanggal booked_date (atau paid_date jika ada)
                return \Carbon\Carbon::parse($payment->paid_date)->format('Y-m-d');
            })
            ->toArray(); // toArray() untuk array functions

        // Bentuk data: ['2025-11-10' => array:1]
        $labels = array_keys($payments);
        $data = [];
        // Sumbu y ambil jumlah value, gunakan count()
        foreach ($payments as $value) {
            array_push($data, count($value));
        }

        // Diproses lewat JS, return JSON
        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }


    // Metode untuk halaman payment
    public function payment($payment_id)
    {
        $payment = Payment::findOrFail($payment_id);
        $orderItems = session('checkout_carts', collect());

        if ($orderItems->isEmpty()) {
            $orderItems = $payment->cart ? collect([$payment->cart]) : collect();
        }

        // Hitung total discount sebagai jumlah diskon per item
        $totalDiscount = 0;
        foreach ($orderItems as $item) {
            if ($item->promo_id) {
                $promo = Promo::find($item->promo_id);
                if ($promo) {
                    $discount = $promo->type == 'percent'
                        ? ($item->total_price * $promo->discount / 100)
                        : $promo->discount;
                    $totalDiscount += $discount;
                }
            }
        }

        return view('cart.payment', compact('payment', 'orderItems', 'totalDiscount'));
    }

    public function exportPdf($paymentId){
        $payment = Payment::findOrFail($paymentId);
        $carts = session('checkout_carts', collect()); // Ambil dari session

        if ($carts->isEmpty()) {
            $carts = $payment->cart ? collect([$payment->cart]) : collect();
        }

        // Hitung total discount sebagai jumlah diskon per item
        $totalDiscount = 0;
        foreach ($carts as $item) {
            if ($item->promo_id) {
                $promo = Promo::find($item->promo_id);
                if ($promo) {
                    $discount = $promo->type == 'percent'
                        ? ($item->total_price * $promo->discount / 100)
                        : $promo->discount;
                    $totalDiscount += $discount;
                }
            }
        }

        view()->share('carts', $carts);
        $pdf = Pdf::loadView('cart.export-pdf', compact('carts', 'totalDiscount'));
        $fileName = 'PAYMENT-' . $paymentId . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
    $request->validate(['quantity' => 'required|integer|min:1']);
    $cart->update(['quantity' => $request->quantity]);

    return redirect()->back()->with('success', 'Quantity diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
    $cart->delete();
    return redirect()->back()->with('success', 'Item dihapus dari keranjang!');
    }
}
