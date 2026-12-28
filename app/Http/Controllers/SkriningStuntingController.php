<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanBalita;
use Illuminate\Http\Request;

class SkriningStuntingController extends Controller
{
    public function index(Request $request)
    {
        $query = PemeriksaanBalita::with([
            'balita', 'kader', 'sesi'
        ])->latest('tanggal_pemeriksaan');

        if ($request->filled('status')) {
            $query->where('status_stunting', $request->status);
        }

        $pemeriksaans = $query->paginate(10)->withQueryString();

        $total = PemeriksaanBalita::count();

        $normal = PemeriksaanBalita::where(
            'status_stunting', 'Normal'
        )->count();

        $sedang = PemeriksaanBalita::where(
            'status_stunting', 'Stunting Sedang'
        )->count();

        $berat = PemeriksaanBalita::where(
            'status_stunting', 'Stunting Berat'
        )->count();

        return view('skrining-stunting.index', compact(
            'pemeriksaans',
            'total',
            'normal',
            'sedang',
            'berat'
        ));
    }
}