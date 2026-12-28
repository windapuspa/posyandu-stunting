<?php

namespace App\Http\Controllers;

use App\Models\Balita;

class MonitoringBalitaController extends Controller
{
    public function index()
    {
        $balita = Balita::with([
            'pemeriksaan' => function ($query) {
                $query->orderBy('tanggal_pemeriksaan', 'asc');
            }
        ])->get();

        return view('monitoring-balita.index', compact('balita'));
    }
}
