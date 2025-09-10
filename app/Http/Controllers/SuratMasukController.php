<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    public function index()
    {
        $suratMasuk = SuratMasuk::with('user')->latest()->paginate(10);
        return view('surat-masuk.index', compact('suratMasuk'));
    }

    public function create()
    {
        return view('surat-masuk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required|unique:surat_masuks,no_surat',
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            // DIUBAH DARI 'file' MENJADI 'file_surat'
            'file_surat' => 'nullable|mimes:pdf,jpg,png,doc,docx|max:2048', 
        ]);

        $filePath = null;
        // DIUBAH DARI 'file' MENJADI 'file_surat'
        if ($request->hasFile('file_surat')) {
            // DIUBAH DARI 'file' MENJADI 'file_surat'
            $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        SuratMasuk::create([
            'no_surat' => $request->no_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'pengirim' => $request->pengirim,
            'perihal' => $request->perihal,
            'file' => $filePath,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil ditambahkan');
    }

    public function show(SuratMasuk $suratMasuk)
    {
        return view('surat-masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk)
    {
        return view('surat-masuk.edit', compact('suratMasuk'));
    }

    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        $request->validate([
            'no_surat' => 'required|unique:surat_masuks,no_surat,' . $suratMasuk->id,
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            // DIUBAH DARI 'file' MENJADI 'file_surat'
            'file_surat' => 'nullable|mimes:pdf,jpg,png,doc,docx|max:2048',
        ]);

        $filePath = $suratMasuk->file;
        // DIUBAH DARI 'file' MENJADI 'file_surat'
        if ($request->hasFile('file_surat')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            // DIUBAH DARI 'file' MENJADI 'file_surat'
            $filePath = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        $suratMasuk->update([
            'no_surat' => $request->no_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'pengirim' => $request->pengirim,
            'perihal' => $request->perihal,
            'file' => $filePath,
        ]);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil diperbarui');
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        if ($suratMasuk->file && Storage::disk('public')->exists($suratMasuk->file)) {
            Storage::disk('public')->delete($suratMasuk->file);
        }
        $suratMasuk->delete();

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil dihapus');
    }
}