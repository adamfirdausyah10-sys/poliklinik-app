@extends('pasien.layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Pilih Poli</h3>

    <div class="row mt-3">
        @foreach($poli as $p)
        <div class="col-md-4">
            <div class="card p-3 mb-3">
                <h5>{{ $p->nama_poli }}</h5>
                <p>{{ $p->keterangan }}</p>
                <a href="{{ route('pasien.daftar_poli.pilih_dokter', $p->id) }}" 
                   class="btn btn-primary btn-sm">Pilih Dokter</a>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
