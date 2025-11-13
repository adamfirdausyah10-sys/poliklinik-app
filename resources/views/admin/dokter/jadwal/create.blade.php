@extends('dokter.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Jadwal Periksa</h3>

    <form method="POST" action="{{ route('dokter.jadwal.store') }}">
        @csrf

        <div class="mb-3">
            <label>Hari</label>
            <input type="text" name="hari" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
