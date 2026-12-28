<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Ibu;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    // Menampilkan data balita dan fitur pencarian
    public function index(Request $request)
    {
        $query = Balita::with('ibu');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $balitas = $query->latest()->paginate(10)->withQueryString();

        return view('balita.index', compact('balitas'));
    }

    // Form tambah balita
    public function create()
    {
        $ibus = Ibu::all();

        return view('balita.create', compact('ibus'));
    }

    // Menyimpan data balita
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ibu_id' => 'required|exists:ibu,id',
            'nama' => 'required|string|max:100',
            'nik' => 'nullable|string|size:16|unique:balita,nik',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
        ]);

        Balita::create($validated);

        return redirect()->route('balita.index')
            ->with('success', 'Data balita berhasil ditambahkan.');
    }

    // Detail balita
    public function show($id)
    {
        $balita = Balita::with('ibu')->findOrFail($id);

        return view('balita.show', compact('balita'));
    }

    // Form edit balita
    public function edit(Balita $balita)
    {
        $ibus = Ibu::all();

        return view('balita.edit', compact('balita', 'ibus'));
    }

    // Memperbarui data balita
    public function update(Request $request, Balita $balita)
    {
        $validated = $request->validate([
            'ibu_id' => 'required|exists:ibu,id',
            'nama' => 'required|string|max:100',
            'nik' => 'nullable|string|size:16|unique:balita,nik,' . $balita->id,
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
        ]);

        $balita->update($validated);

        return redirect()->route('balita.index')
            ->with('success', 'Data balita berhasil diperbarui.');
    }

    // Menghapus data balita
    public function destroy(Balita $balita)
    {
        $balita->delete();

        return redirect()->route('balita.index')
            ->with('success', 'Data balita berhasil dihapus.');
    }
}
