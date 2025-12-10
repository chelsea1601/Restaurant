<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Hash;
use Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function register(Request $request)
    {
        $request->validate( [
            'first_name' => 'required|min:3',
            'last_name'=> 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required|min:8',
        ], [
            'first_name.required' => 'First name wajib diisi',
            'first_name.min' => 'Wajib minimal 3 karakter',
            'last_name.required' => 'Last name wajib diisi',
            'last_name.min' => 'Wajib minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Wajib minimal 8 karakter',
        ]);

        $createData = User::create([
            'name' => $request->first_name .' '. $request->last_name,
            'email' => $request->email,
            'password'=> Hash::make($request->password),
            'role' => 'user'
        ]);

        if($createData){
            return redirect()->route('login')->with('success','Berhasil membuat akun, silahkan login');
        } else{
            return redirect()->route('login')->with('failed','Gagal memproses data! silahkan coba lagi');
        }
    }

     public function authentication(Request $request){
        $request -> validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email Harus DI isi',
            'password.required' => 'Password Harus Di isi'
        ]);
        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)){
            if (Auth::user()->role == 'admin'){
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil Login');
            }
            else {
                return redirect()->route('home')->with('success', 'Berhasil Login');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal Login! pastikan email dan password sesuai');
        }
    }

    public function logout(){
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda Telah Logout');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
