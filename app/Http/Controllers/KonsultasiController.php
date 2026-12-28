<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanBalita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KonsultasiController extends Controller
{
    public function index()
    {
        $konsultasi = Konsultasi::with([
            'pemeriksaanIbu.ibu',
            'pemeriksaanBalita.balita',
            'bidan'
        ])->latest()->get();

        return view('konsultasi.index', compact('konsultasi'));
    }

    public function create()
    {
        $pemeriksaanIbu = PemeriksaanIbuHamil::with('ibu')->latest()->get();
        $pemeriksaanBalita = PemeriksaanBalita::with('balita')->latest()->get();

        return view('konsultasi.create', compact(
            'pemeriksaanIbu',
            'pemeriksaanBalita'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pemeriksaan_ibu_id' => [
                'nullable',
                'required_without:pemeriksaan_balita_id',
                'prohibited_with:pemeriksaan_balita_id',
                'exists:pemeriksaan_ibu_hamil,id'
            ],
            'pemeriksaan_balita_id' => [
                'nullable',
                'required_without:pemeriksaan_ibu_id',
                'prohibited_with:pemeriksaan_ibu_id',
                'exists:pemeriksaan_balita,id'
            ],
            'tanggal_konsultasi' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
            'hasil_konsultasi' => ['required', 'string'],
            'arahan' => ['required', 'string'],
            'tindak_lanjut' => ['nullable', 'string'],
        ]);

        $validated['bidan_id'] = Auth::id();

        Konsultasi::create($validated);

        return redirect()->route('konsultasi.index')
            ->with('success', 'Konsultasi berhasil ditambahkan.');
    }

    public function edit(Konsultasi $konsultasi)
    {
        $pemeriksaanIbu = PemeriksaanIbuHamil::with('ibu')->latest()->get();
        $pemeriksaanBalita = PemeriksaanBalita::with('balita')->latest()->get();

        return view('konsultasi.edit', compact(
            'konsultasi',
            'pemeriksaanIbu',
            'pemeriksaanBalita'
        ));
    }

    public function update(Request $request, Konsultasi $konsultasi)
    {
        $validated = $request->validate([
            'pemeriksaan_ibu_id' => [
                'nullable',
                'required_without:pemeriksaan_balita_id',
                'prohibited_with:pemeriksaan_balita_id',
                'exists:pemeriksaan_ibu_hamil,id'
            ],
            'pemeriksaan_balita_id' => [
                'nullable',
                'required_without:pemeriksaan_ibu_id',
                'prohibited_with:pemeriksaan_ibu_id',
                'exists:pemeriksaan_balita,id'
            ],
            'tanggal_konsultasi' => ['required', 'date'],
            'keluhan' => ['required', 'string'],
            'hasil_konsultasi' => ['required', 'string'],
            'arahan' => ['required', 'string'],
            'tindak_lanjut' => ['nullable', 'string'],
        ]);

        $konsultasi->update($validated);

        return redirect()->route('konsultasi.index')
            ->with('success', 'Konsultasi berhasil diperbarui.');
    }

    public function destroy(Konsultasi $konsultasi)
    {
        $konsultasi->delete();

        return redirect()->route('konsultasi.index')
            ->with('success', 'Konsultasi berhasil dihapus.');
    }
}
