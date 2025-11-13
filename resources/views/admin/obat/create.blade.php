@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Obat</h3>

    <form method="POST" action="{{ route('admin.obat.store') }}">
        @csrf

        <div class="mb-3">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kemasan</label>
            <input type="text" name="kemasan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
