@extends('dokter.layouts.app')

@section('content')
<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h3>Daftar Pasien Untuk Diperiksa</h3>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Keluhan</th>
                <th>Antrian</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daftar as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->pasien->nama }}</td>
                <td>{{ $d->keluhan }}</td>
                <td>{{ $d->no_antrian }}</td>
                <td>
                    @if(!$d->periksa)
                        <a href="{{ route('dokter.periksa.create', $d->id) }}" class="btn btn-primary btn-sm">
                            Periksa
                        </a>
                    @else
                        <span class="badge bg-success">Sudah diperiksa</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
