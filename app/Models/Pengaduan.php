<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'id_siswa','id_admin','judul_pengaduan',
        'deskripsi','foto','tanggal_pengaduan','status'
    ];

    public function siswa() {
        return $this->belongsTo(Siswa::class,'id_siswa');
    }

    public function admin() {
        return $this->belongsTo(Admin::class,'id_admin');
    }
}
