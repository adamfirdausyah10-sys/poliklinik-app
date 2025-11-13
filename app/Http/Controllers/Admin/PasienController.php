<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'alamat'   => 'required|string',
            'no_hp'    => 'required|numeric',
            'no_ktp'   => 'required|numeric',
        ]);

        User::create([
            'nama'      => $request->nama,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'alamat'    => $request->alamat,
            'no_hp'     => $request->no_hp,
            'no_ktp'    => $request->no_ktp,
            'role'      => 'pasien',
        ]);

        return redirect()->route('admin.pasien.index')
                         ->with('success', 'Pasien berhasil ditambahkan.');
    }

    public function edit(User $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $pasien->id,
            'alamat' => 'required|string',
            'no_hp'  => 'required|numeric',
            'no_ktp' => 'required|numeric',
        ]);

        $pasien->update([
            'nama'   => $request->nama,
            'email'  => $request->email,
            'alamat' => $request->alamat,
            'no_hp'  => $request->no_hp,
            'no_ktp' => $request->no_ktp,
        ]);

        return redirect()->route('admin.pasien.index')
                         ->with('success', 'Data pasien berhasil diupdate.');
    }
}
