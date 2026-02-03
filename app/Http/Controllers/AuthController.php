<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginSiswa(Request $r)
    {
        $siswa = Siswa::where('username',$r->username)->first();

        if ($siswa && Hash::check($r->password, $siswa->password)) {
            session(['siswa' => $siswa]);
            return redirect('/siswa/dashboard');
        }

        return back()->with('error','Login siswa gagal');
    }


    public function loginAdmin(Request $r)
    {
        $admin = Admin::where('username',$r->username)->first();

        if ($admin && Hash::check($r->password, $admin->password)) {
            session(['admin' => $admin]);
            return redirect('/admin/dashboard');
        }

        return back()->with('error','Login admin gagal');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
