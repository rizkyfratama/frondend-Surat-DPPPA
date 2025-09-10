@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-lg font-semibold mb-4">Edit Surat Masuk</h2>

    <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="block mb-1">No Surat</label>
            <input type="text" name="no_surat" value="{{ old('no_surat', $suratMasuk->no_surat) }}" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1">Tanggal Surat</label>
            <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $suratMasuk->tanggal_surat) }}" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1">Pengirim</label>
            <input type="text" name="pengirim" value="{{ old('pengirim', $suratMasuk->pengirim) }}" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-3">
            <label class="block mb-1">Perihal</label>
            <input type="text" name="perihal" value="{{ old('perihal', $suratMasuk->perihal) }}" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">File (opsional)</label>
            @if($suratMasuk->file)
                <div class="mb-2">
                    <a href="{{ asset('storage/'.$suratMasuk->file) }}" target="_blank" class="text-blue-600 underline">Lihat file saat ini</a>
                </div>
            @endif
            <input type="file" name="file" class="w-full">
        </div>

        <div class="flex gap-3">
            <!-- Tombol simpan -->
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                💾 Simpan Perubahan
            </button>

            <!-- Tombol batal -->
            <a href="{{ route('surat-masuk.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                ✖ Batal
            </a>
        </div>
    </form>
</div>
@endsection
