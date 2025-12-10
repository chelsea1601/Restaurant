<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Str;
use Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MenuExport;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all();
        return view('admin.menu.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function home()
    {
        $menu = Menu::where('actived', 1)->orderBy('created_at', 'ASC')->limit(4)->get();
        return view('home', compact('menu'));
    }

    public function deactive($id){
        Menu::where('id',$id)->update(['actived' => 0]);
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil menonaktifkan Makanan');
    }

    public function active($id){
        Menu::where('id', $id)->update(['actived' => 1]);
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil mengaktifkan Makanan');
    }

    public function homeMenus(Request $request){
        // ambil $request dari input search
        $nameMenu = $request->search_menu;
        // cek jika input name="search_movie" tidak kosong
        if ($nameMenu != ""){
            // like : mencari data yang mengandung teks tertentu
            // % didepan : mencari kata belakang , % dibelakang : mencari kata di depan % depanbelakang : mencari data depan tengah belakang
            $menus = Menu::where('menu_name', 'LIKE', '%'.$nameMenu.'%')->where('actived', 1)->orderBy('created_at', 'ASC')->get();
        } else {
            $menus = Menu::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }
        return view('menus', compact('menus'));
    }

    public function menuOrder($menu_id){
        // ambil data movie bersama schedule dan cinema
        // karena cinema adanya relasi dengan schedule bukan movie, jadi gunakan schedules.cinema
        $menu = Menu::where('id', $menu_id)->with(['order', 'order.store'])->first();
        // schedules : mengambil relasi schedules
        // schedules.cinema : ambil relasi cinema dari schedules
        // first() : karna mau ambil film
        return view('order.detail', compact('menu'));
    }

    public function create(){
        return view('admin.menu.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'menu_name' => 'required',
            'menu_type' => 'required',
            'menu_description' => 'required',
            'poster' => 'required|mimes:jpg,png,svg,webp,jpeg'
        ],[
            'menu_name.required' => 'Menu Nama Wajib Diisi!',
            'menu_type.required' => 'Menu Type Wajib Diisi!',
            'menu_description' => 'Menu Deskripsi Wajib Diisi',
            'poster.required' => 'Poster Wajib Diisi',
            'poster.mimes' => 'Poster Harus Berupa JPG, PNG, SVG, WEBP, JPEG'
        ]);
        $poster = $request->file('poster');
    //    buat nama baru untuk file nya
    //    format file baru yang diharapkan : <acak>-poster.jpg
    //    getClientOriginalExtension() : mengambil esktensi file yang diupload
       $namaFile = Str::random(10) . "-poster." . $poster->getClientOriginalExtension();
    //    simpan file ke folder storage : storeAs("namasubfolder", namafile, "visibility")
       $path = $poster->storeAs("poster", $namaFile, "public");
       $createData = Menu::create([
        'menu_name' => $request->menu_name,
        'menu_type' => $request->menu_type,
        'menu_description' => $request->menu_description,
        // poster diisi dengan hasil sotreAs(), Hasil penyimpanan file di storage sebelumnya
        'poster' => $path,
        'actived' => 1
       ]);
       if ($createData){
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil! Menambahkan Data');
       } else {
        return redirect()->back()->with('error', 'Gagal! Membuat Data');
       }
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $menu = Menu::find($id);
        return view('admin.menu.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'menu_name' => 'required',
            'menu_description' => 'required'
        ],[
            'menu_name.required' => 'Menu Nama Wajib Diisi!',
            'menu_type.required' => 'Menu Type Wajib Diisi!',
        ]);

        $menu = Menu::find($id);

       if($request->hasFile('poster')){
            $filePath = storage_path('app/public'. $menu->poster);
            if (file_exists($filePath)){
                unlink($filePath);
            }
            $file = $request->file('poster');
            $fileName = 'poster-' . Str::random(10) . '.'.
            $file->getClientOriginalExtension();
            $path = $file->storeAs('poster', $fileName, 'public');
       }

       $updateData = Menu::where('id', $id)->update([
            'menu_name' => $request->menu_name,
            'menu_type' => $request->menu_type,
            'poster' => $request->hasFile('poster') ? $path : $menu->poster,
            'actived' => 1
        ]);

        if ($updateData){
            return redirect()->route('admin.menus.index')->with('success', 'Berhasil! mengubah data');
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
            return redirect()->route('admin.menus.index')->with('error', 'Tidak Dapat Menghapus Data Menu!
            Data Tertaut Dengan Jadwal Tayang');
        }

        Menu::where('id', $id)->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash() {
        $menuTrash = Menu::select('id', 'poster', 'menu_name')->onlyTrashed()->get();
        return view('admin.menu.trash', compact('menuTrash'));
    }

    public function restore($id) {
        $menus = Menu::onlyTrashed()->find($id);
        $menus->restore();
        return redirect()->route('admin.menus.index')->with('success', 'Berhasil Mengembalikan Data!');
    }

    public function deletePermanent($id) {
        $menus = Menu::onlyTrashed()->find($id);
        if ($menus->poster && Storage::disk('public')->exists($menus->poster)){
            Storage::disk( 'public')->delete($menus->poster);
        }

        if ($menus) {
            $menus->forceDelete();
            return redirect()->back()->with('success', 'jadwal berhasil dihapus seutuhnya!');
        } else {
            return redirect()-back()-with('error', 'Film Tidak ditemukan di trash');
        }
    }

    public function export()
    {
        // nama file yng akan di download
        // ekstensi antara xlsx/csv
        $fileName = "data-Menu.xlsx";
        // proses download
        return Excel::download(new MenuExport, $fileName);
    }
}
