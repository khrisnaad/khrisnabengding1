@extends('layouts.app')

@section('title', 'Pilih Dokter')
@section('content_header_title', 'Dokter di ' . $poli->nama_poli)

@section('content_body')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <strong>Daftar Dokter - {{ $poli->nama_poli }}</strong>
        </div>
        <div class="card-body">
            @if($dokters->count())
                <div class="list-group">
                    @foreach ($dokters as $dokter)
                        <a href="{{ route('pasien.periksa.create', ['poli_id' => $poli->id, 'dokter_id' => $dokter->id]) }}" class="list-group-item list-group-item-action">
                            {{ $dokter->name }}
                        </a>
                    @endforeach
                </div>
            @else
                <p>Tidak ada dokter di poli ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
