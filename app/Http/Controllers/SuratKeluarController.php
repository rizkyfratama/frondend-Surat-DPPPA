<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    /**
     * Tampilkan daftar surat keluar.
     */
    public function index()
    {
        $suratKeluars = SuratKeluar::with('user')->latest()->paginate(10);
        return view('surat-keluar.index', compact('suratKeluars'));
    }

    /**
     * Tampilkan form tambah surat keluar.
     */
    public function create()
    {
        return view('surat-keluar.create');
    }

    /**
     * Simpan surat keluar baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required|unique:surat_keluars,no_surat',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file' => 'nullable|mimes:pdf,jpg,png,doc,docx|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('surat_keluar', 'public');
        }

        SuratKeluar::create([
            'no_surat' => $request->no_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'tujuan' => $request->tujuan,
            'perihal' => $request->perihal,
            'file' => $filePath,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('surat-keluar.index')
                         ->with('success', 'Surat Keluar berhasil ditambahkan');
    }

    /**
     * Tampilkan detail surat keluar.
     */
    public function show(SuratKeluar $suratKeluar)
    {
        return view('surat-keluar.show', compact('suratKeluar'));
    }

    /**
     * Tampilkan form edit surat keluar.
     */
    public function edit(SuratKeluar $suratKeluar)
    {
        return view('surat-keluar.edit', compact('suratKeluar'));
    }

    /**
     * Update data surat keluar.
     */
    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        $request->validate([
            'no_surat' => 'required|unique:surat_keluars,no_surat,' . $suratKeluar->id,
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'file' => 'nullable|mimes:pdf,jpg,png,doc,docx|max:2048',
        ]);

        $filePath = $suratKeluar->file;

        // Jika upload file baru, hapus file lama
        if ($request->hasFile('file')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file')->store('surat_keluar', 'public');
        }

        $suratKeluar->update([
            'no_surat' => $request->no_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'tujuan' => $request->tujuan,
            'perihal' => $request->perihal,
            'file' => $filePath,
        ]);

        return redirect()->route('surat-keluar.index')
                         ->with('success', 'Surat Keluar berhasil diperbarui');
    }

    /**
     * Hapus surat keluar.
     */
    public function destroy(SuratKeluar $suratKeluar)
    {
        if ($suratKeluar->file && Storage::disk('public')->exists($suratKeluar->file)) {
            Storage::disk('public')->delete($suratKeluar->file);
        }

        $suratKeluar->delete();

        return redirect()->route('surat-keluar.index')
                         ->with('success', 'Surat Keluar berhasil dihapus');
    }
}
