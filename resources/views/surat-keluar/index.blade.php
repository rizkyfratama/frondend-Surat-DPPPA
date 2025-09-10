@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow border-0 rounded-3">
        {{-- Header Card --}}
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3 px-4">
            <h4 class="mb-0 fw-bold">
                <i class="bi bi-send-check-fill"></i> Daftar Surat Keluar
            </h4>
            <a href="{{ route('surat-keluar.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                <i class="bi bi-plus-circle"></i> Tambah Surat
            </a>
        </div>

        {{-- Body Card --}}
        <div class="card-body p-4">
            {{-- Alert Success --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Alert Error --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-x-circle-fill"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Table Responsive --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center shadow-sm">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 10%">No Surat</th>
                            <th style="width: 15%">Tanggal</th>
                            <th style="width: 20%">Tujuan</th>
                            <th style="width: 20%">Perihal</th>
                            <th style="width: 15%">File</th>
                            <th style="width: 20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($suratKeluars as $surat)
                            <tr>
                                <td class="fw-semibold">{{ $surat->no_surat }}</td>
                                <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</td>
                                <td>{{ $surat->tujuan }}</td>
                                <td>{{ $surat->perihal }}</td>
                                <td>
                                    @if($surat->file)
                                        <a href="{{ asset('storage/'.$surat->file) }}" target="_blank" 
                                           class="btn btn-sm btn-outline-success shadow-sm">
                                           <i class="bi bi-file-earmark-arrow-down"></i> Lihat
                                        </a>
                                    @else
                                        <span class="badge bg-secondary p-2">Tidak Ada</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('surat-keluar.edit', $surat->id) }}" 
                                       class="btn btn-warning btn-sm shadow-sm me-1">
                                        <i class="bi bi-pencil-fill"></i> Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('surat-keluar.destroy', $surat->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger btn-sm shadow-sm">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    <i class="bi bi-inbox fs-4"></i>
                                    <p class="mt-1 mb-0">Belum ada data surat keluar</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-center">
                {{ $suratKeluars->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
