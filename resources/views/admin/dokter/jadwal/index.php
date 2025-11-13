@extends('dokter.layouts.app')

@section('content')
<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h3>Jadwal Periksa</h3>
        <a href="{{ route('dokter.jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwal as $j)
            <tr>
                <td>{{ $j->hari }}</td>
                <td>{{ $j->jam_mulai }}</td>
                <td>{{ $j->jam_selesai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
