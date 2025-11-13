<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use Illuminate\Http\Request;

class PeriksaController extends Controller
{
    public function index()
    {
        // daftar pasien untuk dokter ini
        $daftar = DaftarPoli::whereHas('jadwal', function($q){
            $q->where('id_dokter', auth()->id());
        })->get();

        return view('dokter.periksa.index', compact('daftar'));
    }

    public function create($id)
    {
        $daftarPoli = DaftarPoli::findOrFail($id);

        return view('dokter.periksa.create', compact('daftarPoli'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'catatan'        => 'required|string',
            'biaya_periksa'  => 'required|numeric',
        ]);

        Periksa::create([
            'id_daftar_poli' => $id,
            'tgl_periksa'    => now(),
            'catatan'        => $request->catatan,
            'biaya_periksa'  => $request->biaya_periksa,
        ]);

        return redirect()->route('dokter.periksa.index')
                         ->with('success', 'Pemeriksaan berhasil disimpan.');
    }
}
