<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function tampil_laporan()
    {
        // Ambil data peminjaman per bulan
        $peminjaman = DB::table('peminjaman')
            ->select(
                DB::raw('MONTH(tanggal_kembali) as bulan_angka'),
                DB::raw('MONTHNAME(tanggal_kembali) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan_angka', 'bulan')
            ->orderBy('bulan_angka')
            ->get();

        // Ambil data pengembalian per bulan
        $pengembalian = DB::table('pengembalians')
            ->select(
                DB::raw('MONTH(tanggal_kembali) as bulan_angka'),
                DB::raw('MONTHNAME(tanggal_kembali) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('bulan_angka', 'bulan')
            ->orderBy('bulan_angka')
            ->get();

        // Gabungkan semua bulan unik berdasarkan angka bulan agar urut
        $labels = collect($peminjaman->pluck('bulan_angka'))
            ->merge($pengembalian->pluck('bulan_angka'))
            ->unique()
            ->sort()
            ->values()
            ->map(function ($bulanAngka) use ($peminjaman, $pengembalian) {
                // Ambil nama bulan dari salah satu tabel (bisa dari peminjaman/pengembalian)
                $bulanNama = optional(
                    $peminjaman->firstWhere('bulan_angka', $bulanAngka)
                        ?? $pengembalian->firstWhere('bulan_angka', $bulanAngka)
                )->bulan;

                return [
                    'angka' => $bulanAngka,
                    'nama' => $bulanNama
                ];
            });

        // Siapkan data grafik
        $dataPeminjaman = [];
        $dataPengembalian = [];
        $bulanLabels = [];

        foreach ($labels as $b) {
            $bulanLabels[] = $b['nama'];
            $dataPeminjaman[] = optional($peminjaman->firstWhere('bulan_angka', $b['angka']))->total ?? 0;
            $dataPengembalian[] = optional($pengembalian->firstWhere('bulan_angka', $b['angka']))->total ?? 0;
        }

        return view('laporan', [
            'labels' => $bulanLabels,
            'dataPeminjaman' => $dataPeminjaman,
            'dataPengembalian' => $dataPengembalian,
        ]);
    }
}
