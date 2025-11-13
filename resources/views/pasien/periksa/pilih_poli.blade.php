@extends('layouts.app')

@section('title', 'Pilih Poli')
@section('content_header_title', 'Pilih Poli')

@section('content_body')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <strong>Pilih Poli untuk Pemeriksaan</strong>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach ($polis as $poli)
                    <div class="col-md-4 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">{{ $poli->nama_poli }}</h5>
                                <p class="card-text">{{ $poli->keterangan ?? '-' }}</p>
                                <a href="{{ route('pasien.daftar-dokter', $poli->id) }}" class="btn btn-primary btn-sm">Lihat Dokter</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
