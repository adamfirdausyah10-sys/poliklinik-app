@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Data Pasien</h3>

    <form method="POST" action="{{ route('admin.pasien.update', $pasien->id) }}">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $pasien->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="{{ $pasien->email }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ $pasien->alamat }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="number" name="no_hp" value="{{ $pasien->no_hp }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No KTP</label>
            <input type="number" name="no_ktp" value="{{ $pasien->no_ktp }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
