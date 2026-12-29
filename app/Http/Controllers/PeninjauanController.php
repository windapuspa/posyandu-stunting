<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\PemeriksaanBalita;
use App\Models\PemeriksaanIbuHamil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeninjauanController extends Controller
{
    public function index()
    {
        $pemeriksaanIbu = PemeriksaanIbuHamil::with('ibu')
            ->where('status_review', 'menunggu_review')
            ->orderBy('tanggal_pemeriksaan')->get();

        $pemeriksaanBalita = PemeriksaanBalita::with('balita')
            ->where('status_review', 'menunggu_review')
            ->orderBy('tanggal_pemeriksaan')->get();

        return view('peninjauan.index', compact('pemeriksaanIbu', 'pemeriksaanBalita'));
    }

    public function create(string $jenis, int $id)
    {
        $pemeriksaan = $this->cari($jenis, $id);

        return view('peninjauan.form', compact('jenis', 'pemeriksaan'));
    }

    public function store(Request $request, string $jenis, int $id)
    {
        $pemeriksaan = $this->cari($jenis, $id);

        $data = $request->validate([
            'keluhan' => 'nullable|string',
            'hasil_konsultasi' => 'required|string',
            'arahan' => 'required|string',
            'tindak_lanjut' => 'nullable|string',
        ]);

        DB::transaction(function () use ($data, $jenis, $pemeriksaan, $request) {
            Konsultasi::create($data + [
                "pemeriksaan_{$jenis}_id" => $pemeriksaan->id,
                'bidan_id' => $request->user()->id,
                'tanggal_konsultasi' => now(),
            ]);

            $pemeriksaan->status_review = 'selesai_ditinjau';
            $pemeriksaan->save();
        });

        return redirect()->route('peninjauan.index')->with('success', 'Peninjauan tersimpan.');
    }

    private function cari(string $jenis, int $id)
    {
        $model = $jenis === 'ibu' ? PemeriksaanIbuHamil::class : PemeriksaanBalita::class;

        return $model::where('status_review', 'menunggu_review')->findOrFail($id);
    }
}
