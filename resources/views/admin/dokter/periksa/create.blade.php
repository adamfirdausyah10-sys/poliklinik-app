@extends('dokter.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Form Pemeriksaan</h3>

    <p><b>Nama Pasien:</b> {{ $daftarPoli->pasien->nama }}</p>
    <p><b>Keluhan:</b> {{ $daftarPoli->keluhan }}</p>
    <p><b>No Antrian:</b> {{ $daftarPoli->no_antrian }}</p>

    <form method="POST" action="{{ route('dokter.periksa.store', $daftarPoli->id) }}">
        @csrf

        <div class="mb-3">
            <label>Catatan Pemeriksaan</label>
            <textarea name="catatan" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Biaya Periksa</label>
            <input type="number" name="biaya_periksa" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
