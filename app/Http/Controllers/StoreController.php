<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use App\Exports\StoreExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Order;

class StoreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stores = Store::all();
        return view('admin.store.index', compact('stores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.store.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request ->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop Harus diisi',
            'location.required' => 'lokasi harus diisi',
            'location.min' => 'lokasi harus diisi minimal 8 karakter',
        ]);

        $createData = Store::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($createData){
            return redirect()->route('admin.stores.index')->with('success', 'Berhasil membuat data baru!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function storesList() {
        $stores = Store::all();
        return view('order.stores', compact('stores'));
    }

    public function storeOrders($store_id) {
        $orders = Order::where('store_id', $store_id)->with('menu')->whereHas('menu', function($q) {
            $q->where('actived', 1);
        })->get();
        return view('order.store-orders', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Store $store)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Store::find() => mencari data di route edit cuman 1
        $store = Store::find($id);
        // dd() => cek data
        // dd($store->toArray());

        return view('admin.store.edit', compact('store'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10',
        ],[
            'name.required' => 'Nama Bioskop Harus Diisi',
            'location.required' => 'Lokasi Bioskop Harus Diisi',
            'location.min' => 'Lokasi Bioskok Harus Diisi Minimal 10 Karakter',
        ]);
        //where('id','$id') -> sebelum diupdate wajib cari datanya. untuk mencarinya salah satunya dengan where
        //format -> where('field_di_fillable', $sumberData)
        $updateData = Store::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if ($updateData){
            return redirect()->route('admin.stores.index')->with('success', 'Berhasil! mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $orders = Order::where('menu_id', $id)->count();
        if ($orders) {
            return redirect()->route('admin.stores.index')->with('error', 'Tidak Dapat Menghapus Data Store!
            Data Tertaut Dengan Jadwal Tayang');
        }

        Store::where('id', $id)->delete();
        return redirect()->route('admin.stores.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $storeTrash = Store::select('id', 'name', 'location')->onlyTrashed()->get();
        return view('admin.store.trash', compact('storeTrash'));
    }

    public function restore($id) {
        $store = Store::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $store->restore();
        return redirect()->route('admin.stores.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $store = Store::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $store->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-Store.xlsx";
        // proses download
        return Excel::download(new StoreExport, $fileName);
    }
}
