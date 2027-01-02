<?php

namespace App\Http\Controllers;

use App\Models\Ibu;
use Illuminate\Http\Request;

class IbuController extends Controller
{
    // Menampilkan seluruh data ibu
    public function index(Request $request)
    {
        $query = Ibu::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $ibus = $query->latest()->get();

        return view('ibu.index', compact('ibus'));
    }

    // Menampilkan form tambah ibu
    public function create()
    {
        return view('ibu.create');
    }

    // Menyimpan data ibu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nik' => 'required|string|size:16|unique:ibu,nik',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'tanggal_hpht' => 'nullable|date',
            'status_kehamilan' => 'required|boolean',
        ]);

        // Mengambil ID akun yang sedang login secara otomatis
        $validated['user_id'] = auth()->id();

        Ibu::create($validated);

        return redirect()->route('ibu.index')
            ->with('success', 'Data ibu berhasil ditambahkan.');
    }

    // Menampilkan detail ibu
    public function show(Ibu $ibu)
    {
        return view('ibu.show', compact('ibu'));
    }

    // Menampilkan form edit ibu
    public function edit(Ibu $ibu)
    {
        return view('ibu.edit', compact('ibu'));
    }

    // Memperbarui data ibu
    public function update(Request $request, Ibu $ibu)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nik' => 'required|string|size:16|unique:ibu,nik,' . $ibu->id,
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'tanggal_hpht' => 'nullable|date',
            'status_kehamilan' => 'required|boolean',
        ]);

        $ibu->update($validated);

        return redirect()->route('ibu.index')
            ->with('success', 'Data ibu berhasil diperbarui.');
    }

    // Menghapus data ibu
    public function destroy(Ibu $ibu)
    {
        $ibu->delete();

        return redirect()->route('ibu.index')
            ->with('success', 'Data ibu berhasil dihapus.');
    }
}

