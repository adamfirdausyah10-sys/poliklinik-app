<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Periksa;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use Illuminate\Http\Request;

class DetailPeriksaController extends Controller
{
    public function index($id)
    {
        $periksa = Periksa::findOrFail($id);
        $detail = DetailPeriksa::where('id_periksa', $id)->get();
        $obats = Obat::all();

        return view('dokter.detail_periksa.index', compact('periksa', 'detail', 'obats'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'id_obat' => 'required|exists:obat,id',
            'jumlah'  => 'required|numeric|min:1',
        ]);

        DetailPeriksa::create([
            'id_periksa' => $id,
            'id_obat'    => $request->id_obat,
            'jumlah'     => $request->jumlah,
        ]);

        return redirect()->route('dokter.detail_periksa.index', $id)
                         ->with('success', 'Detail periksa berhasil ditambahkan.');
    }
}
