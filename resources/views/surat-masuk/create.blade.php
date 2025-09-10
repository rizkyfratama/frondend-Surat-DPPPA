@extends('layouts.app')

@section('content')
<div class="card shadow-lg border-0 rounded-3">
    <div class="card-body">
        <h3 class="fw-bold text-secondary mb-4">➕ Tambah Surat Masuk</h3>

        {{-- PERUBAHAN 1: Tambahkan enctype untuk upload file --}}
        <form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- No Surat --}}
            <div class="mb-3">
                <label for="no_surat" class="form-label fw-semibold">No Surat</label>
                <input type="text" name="no_surat" id="no_surat" 
                       class="form-control" placeholder="Masukkan nomor surat" required>
            </div>

            {{-- Tanggal Surat --}}
            <div class="mb-3">
                <label for="tanggal_surat" class="form-label fw-semibold">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" id="tanggal_surat" 
                       class="form-control" required>
            </div>

            {{-- Pengirim --}}
            <div class="mb-3">
                <label for="pengirim" class="form-label fw-semibold">Pengirim</label>
                <input type="text" name="pengirim" id="pengirim" 
                       class="form-control" placeholder="Masukkan nama pengirim" required>
            </div>

            {{-- Perihal --}}
            <div class="mb-3">
                <label for="perihal" class="form-label fw-semibold">Perihal</label>
                <input type="text" name="perihal" id="perihal" 
                       class="form-control" placeholder="Masukkan perihal surat" required>
            </div>

            {{-- PERUBAHAN 2: Tambahkan input untuk file di sini --}}
            <div class="mb-3">
                <label for="file_surat" class="form-label fw-semibold">File Surat (Opsional)</label>
                <input class="form-control" type="file" id="file_surat" name="file_surat">
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    💾 Simpan
                </button>
                <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary">
                    ❌ Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection