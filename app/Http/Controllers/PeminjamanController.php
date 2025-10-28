<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    //
    function tampil_peminjaman() {
        $barang = Barang::get();
        $peminjaman = Peminjaman::get();
        return view('peminjaman',compact('barang', 'peminjaman'));
    }

        function tambah_peminjaman(Request $request)
    {
        $peminjaman = new Peminjaman();
        $peminjaman->id_barang = $request->id_barang;
        $peminjaman->nama = $request->nama;
        $peminjaman->tanggal_kembali = $request->tanggal_kembali;
        $peminjaman->keperluan = $request->keperluan;
        $peminjaman->telepon = $request->telepon;
        $peminjaman->alamat = $request->alamat;

        $peminjaman->save();
        return redirect('/peminjaman')->with('success', 'Peminjam berhasil ditambahkan!');
    }

    function edit_peminjaman($id)
    {
        $peminjaman = Peminjaman::find($id);
        $barang = Barang::get();
        return view('edit_peminjaman', compact('peminjaman', 'barang'));
    }

    function update_peminjaman(Request $request, $id)
    {
        $peminjaman = Peminjaman::find($id);
        $peminjaman->id_barang = $request->id_barang;
        $peminjaman->nama = $request->nama;
        $peminjaman->tanggal_kembali = $request->tanggal_kembali;
        $peminjaman->keperluan = $request->keperluan;
        $peminjaman->telepon = $request->telepon;
        $peminjaman->alamat = $request->alamat;

        $peminjaman->update();
        return redirect('/peminjaman')->with('success', 'Peminjaman berhasil diperbarui!');
    }

    function delete_peminjaman(Request $request , $id)
    {
        $peminjaman = Peminjaman::find($id);
        $peminjaman->delete();

        return redirect('/peminjaman')->with('success', 'Peminjaman berhasil dihapus!');
    }
}
