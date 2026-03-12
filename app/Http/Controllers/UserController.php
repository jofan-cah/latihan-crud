<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // R - Tampilkan semua user
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // C - Form tambah user
    public function create()
    {
        return view('users.create');
    }

    // C - Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $namaFoto = $request->file('foto')->store('foto-user', 'public');
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'foto'     => $namaFoto,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan!');
    }

    // U - Form edit
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // U - Simpan perubahan
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-user', 'public');
        }

        $user->update($data);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil diupdate!');
    }

    // D - Hapus user
    public function destroy(User $user)
    {
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();
        return redirect()->route('users.index')
                         ->with('success', 'User berhasil dihapus!');
    }
}
