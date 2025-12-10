<?php

namespace App\Http\Controllers;

use App\Exports\OrderExport;
use App\Models\Cart;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stores = Store::all();
        $menus = Menu::all();

        // with() : memanggil detail relasi, tidak hanya angka id saja
        // isi with() dari function relasi di model
        $orders = Order::with(['store', 'menu'])->get();

        return view('admin.order.index', compact('stores', 'menus', 'orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $request->validate([
        'store_id' => 'required',
        'menu_id' => 'required',
        'price' => 'required|numeric',
    ], [
        'store_id.required' => 'Store Harus Dipilih',
        'menu_id.required' => 'Menu Harus Dipilih',
        'price.required' => 'Harga Harus Diisi',
        'price.numeric' => 'Harga Harus Diisi Dengan Angka',
    ]);

    // updateOrCreate([1],[2]) :
    // [1] adalah kriteria pencarian (Keys to search for)
    // [2] adalah nilai yang akan di-update atau ditambahkan (Values to update or insert)
    $createData = Order::updateOrCreate(
        [
            'store_id' => $request->store_id,
            'menu_id' => $request->menu_id,
        ],
        [
            'price' => $request->price,
        ]
    );

    if ($createData) {
        return redirect()->route('admin.orders.index')->with('success', 'Berhasil Menambahkan/Memperbarui Data Order!');
    } else {
        return redirect()->back()->with('error', 'Gagal! Coba Lagi');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order, $id)
    {
        $order = Order::where('id', $id)->with(['store', 'menu'])->first();
        return view('admin.order.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order, $id)
    {
        $request->validate([
            'price' => 'required|numeric'
        ],[
            'price.required' => 'Harga Wajib Diisi!',
            'price.numeric' => 'Harga Wajib Berupa Angka',
        ]);

        $updateData = Order::where('id', $id)->update([
            'price' => $request->price
        ]);

         if ($updateData) {
            return redirect()->route('admin.orders.index')->with('success', 'Berhasil Mengubah Data');
        } else {
            return redirect()->back()-with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order, $id)
    {
        Order::where('id', $id)->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $orderTrash = Order::with(['store', 'menu'])->onlyTrashed()->get();
        return view('admin.order.trash', compact('orderTrash'));
    }

    public function restore($id) {
        $order = Order::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $order->restore();
        return redirect()->route('admin.orders.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $order = Order::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $order->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-Order.xlsx";
        // proses download
        return Excel::download(new OrderExport(), $fileName);
    }



    public function showDetails($orderId)
    {
        // 1. Ambil Order berdasarkan ID, dengan eager loading Store dan Menu.
        // firstOrFail() akan melempar 404 jika Order tidak ditemukan.
        $order = Order::where('id', $orderId)->with('store', 'menu')->firstOrFail();

        // 3. Kirim ketiga variabel yang dibutuhkan View ke Blade.
        return view('order.show-details', compact('order'));
    }
}
