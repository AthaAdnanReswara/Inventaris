<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\pengembalian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    //
    function tampil_pengembalian () {
        $pengembalian = Pengembalian::with('barang')->get();
        return view('pengembalian', compact('pengembalian'));
    }

    public function kembalikan(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $tanggalDikembalikan = $request->input('tanggal_dikembalikan', now()->toDateString());

        // Menentukan status
        $status = (strtotime($tanggalDikembalikan) <= strtotime($peminjaman->tanggal_kembali))
            ? 'returned'
            : 'late';

        // Simpan data ke tabel pengembalians
        pengembalian::create([
            'id_barang' => $peminjaman->id_barang,
            'nama_peminjam' => $peminjaman->nama,
            'tanggal_pinjam' => $peminjaman->created_at->toDateString(),
            'tanggal_kembali' => $peminjaman->tanggal_kembali,
            'tanggal_dikembalikan' => $tanggalDikembalikan,
            'status' => $status,
            'keperluan' => $peminjaman->keperluan,
            'telepon' => $peminjaman->telepon,
            'alamat' => $peminjaman->alamat,
        ]);

        //hapus data dari tabel peminjaman
        $peminjaman->delete();

        // Update stock barang
        $barang = Barang::find($peminjaman->id_barang);
        if ($barang) {
            $barang->jumlah += 1;
            $barang->save();
        }

        return redirect('/peminjaman')->with('success', 'peminjaman berhasil di retruned');
    }

    function delete(Request $request) {
        $pengembalian = pengembalian::find($request->id);
        $pengembalian->delete();
        return redirect('/pengembalian')->with('success', 'Peminjaman berhasil dihapus!');
        // return redirect()->back();
    }

    function cetak() {
        $pengembalian = Pengembalian::all();
        $pdf = Pdf::loadView('cetak_laporan', compact('pengembalian'));
        return $pdf->stream('laporan.pdf');
    }
}
