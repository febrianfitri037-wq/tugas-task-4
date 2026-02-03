<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Siswa;

class PengaduanController extends Controller
{
    // Dashboard admin melihat semua pengaduan
    public function index()
    {
        $data = Pengaduan::with('siswa')->get();
        return view('admin.dashboard', compact('data'));
    }

    // Siswa mengirim pengaduan
    public function store(Request $r)
    {
        Pengaduan::create([
            'id_siswa' => session('siswa')->id_siswa, // dari session login
            'judul_pengaduan' => $r->judul,
            'deskripsi' => $r->deskripsi,
            'tanggal_pengaduan' => date('Y-m-d'),
            'status' => 'Menunggu'
        ]);

        return redirect('/siswa/dashboard');
    }

    // Admin update status
    public function updateStatus($id)
    {
        Pengaduan::where('id_pengaduan', $id)->update([
            'status' => 'Selesai'
        ]);

        return redirect('/admin/dashboard');
    }
}
