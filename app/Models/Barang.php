<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    // Koneksikan table
    protected $table = 'barang';

    function peminjaman() {
        return $this->hasMany(Peminjaman::class, 'id_barang');
    }

    function pengembalian() {
        return $this->hasMany(pengembalian::class, 'id_barang');
    }
}
