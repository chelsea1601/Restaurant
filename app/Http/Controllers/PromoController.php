<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('admin.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request -> validate([
            'promo_code' => 'required',
            'type' => 'required',
            'discount' => 'required'
        ],[
            'promo_code.required' => 'Kode Promo Wajib Diisi',
            'type.required' => 'Wajib  Memilih Tipe Promo',
            'discount.required' => 'Jumlah Diskon Wajib Diisi',
        ]);

        if ($request->type == 'percent' && $request->discount > 100){
            return back()->withErrors([
                'discount' => 'Diskon persentase tidak boleh melebihi 100.'
            ]);
        } elseif ($request->type == 'rupiah' && $request->discount < 500){
            return back()->withErrors([
                'discount' => 'Diskon minimal untuk Rupiah adalah 500.'
            ]);
        }

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1
        ]);
        if ($createData){
            return redirect()->route('admin.promos.index')->with('success', 'Berhasil membuat data baru!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
         $promos = Promo::find($id);

        return view('admin.promo.edit', compact('promos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request -> validate([
            'promo_code' => 'required',
            'type' => 'required',
            'discount' => 'required|numeric',
        ],[
            'promo_code.required' => 'Kode Promo Wajib Diisi',
            'type.required' => 'Wajib  Memilih Tipe Promo',
            'discount.required' => 'Jumlah Diskon Wajib Diisi'
        ]);

        if ($request->type == 'percent' && $request->discount > 100){
            return back()->withErrors([
                'discount' => 'Diskon persentase tidak boleh melebihi 100.'
            ]);
        } elseif ($request->type == 'rupiah' && $request->discount < 500){
            return back()->withErrors([
                'discount' => 'Diskon minimal untuk Rupiah adalah 500.'
            ]);
        }

        $updateData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1
        ]);
        if ($updateData){
            return redirect()->route('admin.promos.index')->with('success', 'Berhasil Mengubah Data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Promo::where('id', $id)->delete();
        return redirect()->route('admin.promos.index')->with('success', 'Berhasil menghapus data!');
    }

    public function restore($id) {
        $promo = Promo::onlyTrashed()->find($id);
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa delete_at)
        $promo->restore();
        return redirect()->route('admin.promos.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $promo = Promo::onlyTrashed()->find($id);
        // forceDelete() : menghapus data secara permanen, data hilang bahkan dari databasenya
        $promo->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Menghapus Data Seutuhnya!');
    }


}
