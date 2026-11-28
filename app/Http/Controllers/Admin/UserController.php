<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Menampilkan daftar semua akun pengguna
    public function index(Request $request)
    {
        $query = \App\Models\User::query();

    // Jika ada input search, filter berdasarkan nama
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $users = $query->paginate(10); // Menggunakan pagination agar rapi

    return view('admin.users.index', compact('users'));
    }

    // Menampilkan formulir edit hak akses pengguna
    public function edit(User $user)
    {
        // Pilihan hak akses disesuaikan dengan spesifikasi enum di proposal
        $roles = ['admin', 'staff', 'customer'];
        return view('admin.users.edit_akun', compact('user', 'roles'));
    }

    // Memperbarui data dan hak akses pengguna
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,staff,customer',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus akun pengguna dari sistem
    public function destroy(User $user)
    {
        // Validasi agar admin tidak menghapus akun dirinya sendiri secara tidak sengaja
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}