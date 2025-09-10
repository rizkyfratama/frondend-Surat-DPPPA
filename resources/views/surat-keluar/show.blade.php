@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">📄 Detail Surat Keluar</h3>

    <div class="card">
        <div class="card-body">
            <p><strong>No Surat:</strong> {{ $suratKeluar->no_surat }}</p>
            <p><strong>Tanggal Surat:</strong> {{ \Carbon\Carbon::parse($suratKeluar->tanggal_surat)->format('d-m-Y') }}</p>
            <p><strong>Tujuan:</strong> {{ $suratKeluar->tujuan }}</p>
            <p><strong>Perihal:</strong> {{ $suratKeluar->perihal }}</p>
            <p>
                <strong>File:</strong><br>
                @if($suratKeluar->file)
                    <a href="{{ asset('storage/'.$suratKeluar->file) }}" target="_blank" class="btn btn-info btn-sm">Lihat File</a>
                @else
                    <span class="badge bg-secondary">Tidak Ada File</span>
                @endif
            </p>
        </div>
    </div>

    <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
