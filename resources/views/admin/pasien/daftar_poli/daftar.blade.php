@extends('pasien.layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Daftar ke Poli</h3>

    <p><b>Dokter:</b> {{ $jadwal->dokter->nama }}</p>
    <p><b>Hari:</b> {{ $jadwal->hari }}</p>
    <p><b>Jam:</b> {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</p>

    <form method="POST" action="{{ route('pasien.daftar_poli.store', $jadwal->id) }}">
        @csrf

        <div class="mb-3">
            <label>Keluhan</label>
            <textarea name="keluhan" class="form-control" required></textarea>
        </div>

        <button class="btn btn-primary">Daftar</button>
    </form>

</div>
@endsection
