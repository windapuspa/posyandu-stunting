<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalKader = User::where('role', 'kader')->count();
        $totalBidan = User::where('role', 'bidan')->count();
        $totalIbu = User::where('role', 'ibu')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalKader',
            'totalBidan',
            'totalIbu'
        ));
    }

    // Menampilkan Data Pengguna
    public function index()
    {
        $users = User::all();

        return view('admin.users.index', compact('users'));
    }

    // Form Tambah Pengguna
    public function create()
    {
        return view('admin.users.create');
    }

    // Menyimpan Pengguna
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,kader,bidan,ibu',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Form Edit Pengguna
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Update Data Pengguna
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => 'required|in:admin,kader,bidan,ibu',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Hapus Pengguna
    public function destroy(User $user)
    {
        // Mencegah admin menghapus akunnya sendiri
        if ($user->id == Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
