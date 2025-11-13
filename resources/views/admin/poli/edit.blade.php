@extends('admin.layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Poli</h3>

    <form method="POST" action="{{ route('admin.poli.update', $poli->id) }}">
        @csrf
        <div class="mb-3">
            <label>Nama Poli</label>
            <input type="text" name="nama_poli" value="{{ $poli->nama_poli }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ $poli->keterangan }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
