<?php

namespace App\Http\Controllers;

use App\Models\SesiPertemuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiPertemuanController extends Controller
{
    public function index()
    {
        $sesis = SesiPertemuan::with('pembuat')
            ->latest('tanggal_pertemuan')
            ->paginate(10);

        return view('sesi.index', compact('sesis'));
    }

    public function create()
    {
        return view('sesi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_sesi' => 'required|string|max:100',
            'tanggal_pertemuan' => 'required|date',
            'jenis_pemeriksaan' => 'required|in:ibu_hamil,balita,keduanya',
            'keterangan' => 'nullable|string',
            'status_sesi' => 'required|in:direncanakan,berlangsung,selesai',
        ]);

        $data['dibuat_oleh'] = Auth::id();

        SesiPertemuan::create($data);

        return redirect()->route('sesi-pertemuan.index')
            ->with('success', 'Sesi pertemuan berhasil ditambahkan.');
    }

    public function edit(SesiPertemuan $sesi_pertemuan)
    {
        return view('sesi.edit', ['sesi' => $sesi_pertemuan]);
    }

    public function update(Request $request, SesiPertemuan $sesi_pertemuan)
    {
        $data = $request->validate([
            'nama_sesi' => 'required|string|max:100',
            'tanggal_pertemuan' => 'required|date',
            'jenis_pemeriksaan' => 'required|in:ibu_hamil,balita,keduanya',
            'keterangan' => 'nullable|string',
            'status_sesi' => 'required|in:direncanakan,berlangsung,selesai',
        ]);

        $sesi_pertemuan->update($data);

        return redirect()->route('sesi-pertemuan.index')
            ->with('success', 'Sesi pertemuan berhasil diperbarui.');
    }

    public function destroy(SesiPertemuan $sesi_pertemuan)
    {
        if (
            $sesi_pertemuan->pemeriksaanIbu()->exists() ||
            $sesi_pertemuan->pemeriksaanBalita()->exists()
        ) {
            return back()->with('error', 'Sesi tidak dapat dihapus karena sudah memiliki data pemeriksaan.');
        }

        $sesi_pertemuan->delete();

        return redirect()->route('sesi-pertemuan.index')
            ->with('success', 'Sesi pertemuan berhasil dihapus.');
    }
}