<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    //
    protected $table = 'peminjaman' ;

    //Bentuk relasi dengan barang
    //nanti untuk manggil barangnya tinggal
    //peminjaman->barang->nama
    function barang() {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}
