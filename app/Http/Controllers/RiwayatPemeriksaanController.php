<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanBalita;

class RiwayatPemeriksaanController extends Controller
{
    public function index()
    {
        $riwayatIbu = PemeriksaanIbuHamil::with('ibu')
            ->latest('tanggal_pemeriksaan')
            ->get();

        $riwayatBalita = PemeriksaanBalita::with('balita')
            ->latest('tanggal_pemeriksaan')
            ->get();

        return view('riwayat-pemeriksaan.index', compact(
            'riwayatIbu',
            'riwayatBalita'
        ));
    }
}
