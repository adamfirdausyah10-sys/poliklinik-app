<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarPoliController extends Controller
{
    public function index()
    {
        $poli = Poli::all();
        return view('pasien.daftar_poli.index', compact('poli'));
    }

    public function pilihDokter($id)
    {
        $jadwal = JadwalPeriksa::where('id_poli', $id)->get();
        return view('pasien.daftar_poli.pilih_dokter', compact('jadwal'));
    }

    public function daftar($id)
    {
        $jadwal = JadwalPeriksa::findOrFail($id);
        return view('pasien.daftar_poli.daftar', compact('jadwal'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'keluhan' => 'required|string',
        ]);

        // Hitung no antrian otomatis
        $antrian = DaftarPoli::where('id_jadwal', $id)->count() + 1;

        DaftarPoli::create([
            'id_pasien'  => Auth::id(),
            'id_jadwal'  => $id,
            'keluhan'    => $request->keluhan,
            'no_antrian' => $antrian,
        ]);

        return redirect()->route('pasien.daftar_poli.index')
                         ->with('success', 'Berhasil daftar poli!');
    }
}
