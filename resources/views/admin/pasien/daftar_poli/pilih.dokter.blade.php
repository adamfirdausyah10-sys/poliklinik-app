@extends('pasien.layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Pilih Jadwal Dokter</h3>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Dokter</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwal as $j)
            <tr>
                <td>{{ $j->dokter->nama }}</td>
                <td>{{ $j->hari }}</td>
                <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                <td>
                    <a href="{{ route('pasien.daftar_poli.daftar', $j->id) }}" 
                       class="btn btn-primary btn-sm">Daftar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
