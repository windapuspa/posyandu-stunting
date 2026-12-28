<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\PemeriksaanBalita;
use App\Models\PemeriksaanIbuHamil;

class GrafikLaporanController extends Controller
{
    public function index()
    {
        // Rekap jumlah data
        $totalBalita = Balita::count();
        $totalPemeriksaanBalita = PemeriksaanBalita::count();
        $totalPemeriksaanIbu = PemeriksaanIbuHamil::count();

        // Rata-rata berat dan tinggi badan berdasarkan bulan
        $perkembangan = PemeriksaanBalita::selectRaw("
                DATE_FORMAT(tanggal_pemeriksaan, '%Y-%m') as bulan,
                AVG(berat_badan) as rata_berat,
                AVG(tinggi_badan) as rata_tinggi
            ")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Rekap status stunting
        $statusStunting = PemeriksaanBalita::selectRaw(
                'status_stunting, COUNT(*) as total'
            )
            ->groupBy('status_stunting')
            ->get();

        return view('grafik-laporan.index', compact(
            'totalBalita',
            'totalPemeriksaanBalita',
            'totalPemeriksaanIbu',
            'perkembangan',
            'statusStunting'
        ));
    }
}
