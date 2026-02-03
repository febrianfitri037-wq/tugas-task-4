<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    
    protected $primaryKey = 'id_admin';
    protected $fillable = ['nama_admin','username','password'];
    protected $hidden = ['password'];

    public function pengaduan() {
        return $this->hasMany(Pengaduan::class,'id_admin');
    }
}


