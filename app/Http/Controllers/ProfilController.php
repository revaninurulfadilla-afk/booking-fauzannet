<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show()
    {
        $u = Auth::user();

        return view('profil.index', [
            'akun' => [
                'nama' => $u->name,
                'username' => $u->username,
                'peran' => $u->role === 'owner' ? 'Owner' : 'Admin',
                'dibuat' => $u->created_at?->locale('id')->translatedFormat('d F Y'),
            ],
            'urlBeranda' => route($u->role === 'owner' ? 'owner.beranda' : 'admin.beranda'),
        ]);
    }

    public function ubahNama(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:100'], [
            'nama.required' => 'Nama tidak boleh kosong.',
            'nama.max' => 'Nama maksimal 100 karakter.',
        ]);

        Auth::user()->update(['name' => $data['nama']]);

        return back()->with('sukses', 'Nama berhasil diperbarui.');
    }

    public function ubahPassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 6 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
        ]);

        $user = Auth::user();

        if (!Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $user->update(['password' => $data['password_baru']]); // otomatis di-hash oleh model

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}