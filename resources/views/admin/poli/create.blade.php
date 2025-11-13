@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Poli</h3>

    <form method="POST" action="{{ route('admin.poli.store') }}">
        @csrf
        <div class="mb-3">
            <label>Nama Poli</label>
            <input type="text" name="nama_poli" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
