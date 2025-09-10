@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold text-primary">
                ✏️ Edit Surat Keluar
            </h4>
            <a href="{{ route('surat-keluar.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            {{-- Alert jika ada error --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>⚠️ Terjadi kesalahan!</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form Edit --}}
            <form action="{{ route('surat-keluar.update', $suratKeluar->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- No Surat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">No Surat</label>
                    <input type="text" name="no_surat" class="form-control shadow-sm" 
                           value="{{ old('no_surat', $suratKeluar->no_surat) }}" required>
                </div>

                {{-- Tanggal Surat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Surat</label>
                    <input type="date" name="tanggal_surat" class="form-control shadow-sm" 
                           value="{{ old('tanggal_surat', $suratKeluar->tanggal_surat) }}" required>
                </div>

                {{-- Tujuan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tujuan</label>
                    <input type="text" name="tujuan" class="form-control shadow-sm" 
                           value="{{ old('tujuan', $suratKeluar->tujuan) }}" required>
                </div>

                {{-- Perihal --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Perihal</label>
                    <input type="text" name="perihal" class="form-control shadow-sm" 
                           value="{{ old('perihal', $suratKeluar->perihal) }}" required>
                </div>

                {{-- File --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">File</label>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @if ($suratKeluar->file)
                            <a href="{{ asset('storage/'.$suratKeluar->file) }}" target="_blank" 
                               class="btn btn-success btn-sm shadow-sm">
                                <i class="bi bi-file-earmark-arrow-down"></i> Lihat File Lama
                            </a>
                        @else
                            <span class="badge bg-secondary">Tidak ada file</span>
                        @endif
                    </div>
                    <input type="file" name="file" class="form-control shadow-sm" 
                           accept=".pdf,.jpg,.png,.doc,.docx">
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-warning shadow-sm">
                        <i class="bi bi-save2"></i> Update Data
                    </button>
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary shadow-sm">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
