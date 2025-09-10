@extends('layouts.app')

@section('content')
<div class="bg-white p-6 shadow-lg rounded-xl">
    {{-- Header Judul dan Tombol Tambah --}}
    <div class="flex justify-between items-center mb-5">
        <h1 class="text-2xl font-bold text-gray-700 flex items-center gap-2">
            📥 Daftar Surat Masuk
        </h1>
        <a href="{{ route('surat-masuk.create') }}"
           class="bg-gradient-to-r from-sky-400 to-sky-600 hover:from-sky-500 hover:to-sky-700 
                  text-white px-5 py-2 rounded-lg shadow-md flex items-center gap-2 transition duration-300">
            ➕ Tambah Surat
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-green-100 border border-green-300 text-green-700 shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Surat Masuk --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border border-gray-200 rounded-lg shadow-md">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-3 text-black font-bold">No Surat</th>
                    <th class="px-4 py-3 text-black font-bold">Tanggal</th>
                    <th class="px-4 py-3 text-black font-bold">Pengirim</th>
                    <th class="px-4 py-3 text-black font-bold">Perihal</th>
                    <th class="px-4 py-3 text-black font-bold">File</th>
                    <th class="px-4 py-3 text-black font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratMasuk as $surat)
                    <tr class="border-b hover:bg-gray-50 transition duration-200">
                        <td class="px-4 py-3">{{ $surat->no_surat }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d M Y') }}</td>
                        <td class="px-4 py-3">{{ $surat->pengirim }}</td>
                        <td class="px-4 py-3">{{ $surat->perihal }}</td>
                        
                        {{-- SEL DATA UNTUK FILE --}}
                        <td class="px-4 py-3">
                            {{-- DIUBAH DARI $surat->file_path MENJADI $surat->file --}}
                            @if($surat->file)
                                <a href="{{ asset('storage/' . $surat->file) }}" target="_blank"
                                   class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1 rounded-lg shadow-md transition duration-300 inline-block">
                                   📄 Lihat
                                </a>
                            @else
                                <span class="text-gray-400 italic">N/A</span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-center space-x-2">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('surat-masuk.edit', $surat->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg shadow-md transition duration-300">
                                ✏️ Edit
                            </a>

                            {{-- Tombol Hapus --}}
                            <form action="{{ route('surat-masuk.destroy', $surat->id) }}"
                                  method="POST" class="inline-block"
                                  onsubmit="return confirm('Yakin mau hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow-md transition duration-300">
                                    🗑 Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-gray-500">
                            ⚠️ Belum ada surat masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $suratMasuk->links() }}
    </div>
</div>
@endsection
