<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthControlle extends Controller
{
    function Tampil_login(){
        return view('login');
    }
    function Tampil_register(){
        return view('register');
    }
    function Submit_register(Request $request){

        // dd($request->all());  //data_dump
        $cek_user = User::where('email', $request->email)->first();
        if ($cek_user) {
            //kembali ke halaman sebelumnya dengan pesan error
            return redirect()->back()->with('error', 'Email sudah terdaftar, silahkan gunakan email lain');
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password );
        $user->save();

        return redirect('/login')->with('success', 'Registrasi berhasil, silahkan login');

    }
    function submit_login(Request $request){
        $data = $request-> only('email', 'password');
        if(Auth::attempt($data)){
            return redirect('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Email atau password salah');
        }
    }

    function submit_logout(){
        Auth::logout();
        return redirect('login')->with('suksus ','Anda berhasih logout');
    }
}
