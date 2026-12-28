<?php

namespace App\Http\Controllers;

use App\Models\Ibu;
use App\Models\SesiPertemuan;
use App\Models\PemeriksaanIbuHamil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemeriksaanIbuHamilController extends Controller
{
    public function index()
    {
        $pemeriksaans = PemeriksaanIbuHamil::with([
            'ibu', 'sesi', 'kader'
        ])->latest('tanggal_pemeriksaan')->paginate(10);

        return view('pemeriksaan-ibu.index', compact('pemeriksaans'));
    }

    public function create()
    {
        $ibus = Ibu::where('status_kehamilan', true)
            ->orderBy('nama')->get();

        $sesis = SesiPertemuan::whereIn(
            'jenis_pemeriksaan',
            ['ibu_hamil', 'keduanya']
        )->orderByDesc('tanggal_pertemuan')->get();

        return view('pemeriksaan-ibu.create', compact('ibus', 'sesis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ibu_id' => 'required|exists:ibu,id',
            'sesi_pertemuan_id' => 'required|exists:sesi_pertemuan,id',
            'tanggal_pemeriksaan' => 'required|date',
            'usia_kehamilan' => 'required|integer|min:1|max:45',
            'berat_badan' => 'required|numeric|min:20|max:300',
            'lila' => 'required|numeric|min:5|max:80',
            'tekanan_darah' => 'required|string|max:20',
            'hb' => 'required|numeric|min:1|max:30',
            'catatan' => 'nullable|string',
        ]);

        $data['kader_id'] = Auth::id();

        PemeriksaanIbuHamil::create($data);

        return redirect()->route('pemeriksaan-ibu-hamil.index')
            ->with('success', 'Pemeriksaan ibu hamil berhasil disimpan.');
    }
}