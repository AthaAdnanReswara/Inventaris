<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    function mengelola_barang()
    {
        $barang = Barang::get();
        return view('mengelola_barang', compact('barang'));
    }

    function tambah_barang(Request $request)
    {
        $barang = new Barang();
        $barang->nama = $request->nama;
        $barang->jumlah = $request->jumlah;
        $barang->tipe = $request->tipe;

        if ($request->gambar) {
            $file = $request->file('gambar');
            $nama_gambar = time() . '.' . $file->getClientOriginalExtension();
            $file->move('uploads', $nama_gambar);
            $barang->gambar = $nama_gambar;
        }

        $barang->save();
        return redirect('/mengelola_barang')->with('success', 'Barang berhasil ditambahkan!');
    }

    function edit_barang($id)
    {
        $barang = Barang::find($id);
        return view('edit_barang', compact('barang'));
    }

    function update_barang(Request $request, $id)
    {
        $barang = Barang::find($id);
        $barang->nama = $request->nama;
        $barang->jumlah = $request->jumlah;
        $barang->tipe = $request->tipe;
        if ($request->gambar) {
            $file = $request->file('gambar');
            $nama_gambar = time() . '.' . $file->getClientOriginalExtension();
            $file->move('uploads', $nama_gambar);
            $barang->gambar = $nama_gambar;
        }

        $barang->update();
        return redirect('/mengelola_barang')->with('success', 'Barang berhasil diperbarui!');
    }

    function delete_barang(Request $request , $id)
    {
        $barang = Barang::find($id);
        $barang->delete();

        return redirect('/mengelola_barang')->with('success', 'Barang berhasil dihapus!');
    }
}
