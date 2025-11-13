@extends('dokter.layouts.app')

@section('content')
<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h3>Detail Pemeriksaan Pasien</h3>

    <p><b>Nama Pasien:</b> {{ $periksa->daftarPoli->pasien->nama }}</p>
    <p><b>Keluhan:</b> {{ $periksa->daftarPoli->keluhan }}</p>
    <p><b>Catatan Dokter:</b> {{ $periksa->catatan }}</p>
    <p><b>Biaya Periksa:</b> Rp{{ $periksa->biaya_periksa }}</p>

    <hr>

    <h4>Obat yang Diberikan</h4>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nama Obat</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr>
                <td>{{ $d->obat->nama_obat }}</td>
                <td>{{ $d->jumlah }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h4>Tambahkan Obat</h4>

    <form method="POST" action="{{ route('dokter.detail_periksa.store', $periksa->id) }}">
        @csrf

        <div class="mb-3">
            <label>Obat</label>
            <select name="id_obat" class="form-control" required>
                @foreach($obats as $o)
                    <option value="{{ $o->id }}">{{ $o->nama_obat }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <button class="btn btn-primary">Tambah</button>
    </form>

</div>
@endsection
