<?php

namespace App\Models;

use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Database\Eloquent\Model;

class pengembalian extends Model
{
    //
    protected $fillable = [
        'id_barang',
        'nama_peminjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'status',
        'keperluan',
        'telepon',
        'alamat',

    ];


    function barang() {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}
