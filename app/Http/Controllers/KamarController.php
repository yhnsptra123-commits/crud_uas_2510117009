<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class KamarController extends Controller
{
    // Halaman Depan (Publik tanpa login)
    public function home()
    {
        $kamars = Kamar::latest()->get();
        return view('frontend.home', compact('kamars'));
    }

    // Halaman Daftar Data (Backend)
    public function index()
    {
        $kamars = Kamar::latest()->get();
        return view('backend.kamar.index', compact('kamars'));
    }

    // Form Tambah Data
    public function create()
    {
        return view('backend.kamar.create');
    }

    // Simpan Data Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kamar'        => 'required|string|max:20|unique:kamars,id_kamar',
            'gambar'          => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tipe_kamar'      => 'required|string|max:100',
            'harga_per_malam' => 'required|integer|min:10000',
            'fasilitas'       => 'required|string',
            'status'          => 'required|in:Tersedia,Terisi,Maintenance',
            'kapasitas_orang' => 'required|integer|min:1|max:20',
        ], [
            'required' => 'Kolom :attribute wajib diisi!',
            'unique'   => 'ID Kamar sudah terdaftar, gunakan ID lain.',
            'image'    => 'File harus berupa gambar (jpg, jpeg, png, webp).',
            'max'      => 'Ukuran maksimal :attribute melebihi batas.',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        Kamar::create($validated);

        return redirect()->route('kamar.index')->with('success', 'Data Kamar Hotel berhasil ditambahkan!');
    }

    // Detail Kamar
    public function show(string $id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('backend.kamar.show', compact('kamar'));
    }

    // Form Edit Data
    public function edit(string $id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('backend.kamar.edit', compact('kamar'));
    }

    // Update Data
    public function update(Request $request, string $id)
    {
        $kamar = Kamar::findOrFail($id);

        $validated = $request->validate([
            'gambar'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'tipe_kamar'      => 'required|string|max:100',
            'harga_per_malam' => 'required|integer|min:10000',
            'fasilitas'       => 'required|string',
            'status'          => 'required|in:Tersedia,Terisi,Maintenance',
            'kapasitas_orang' => 'required|integer|min:1|max:20',
        ], [
            'required' => 'Kolom :attribute wajib diisi!',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
                Storage::disk('public')->delete($kamar->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        $kamar->update($validated);

        return redirect()->route('kamar.index')->with('success', 'Data Kamar Hotel berhasil diperbarui!');
    }

    // Hapus Data
    public function destroy(string $id)
    {
        $kamar = Kamar::findOrFail($id);

        if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
            Storage::disk('public')->delete($kamar->gambar);
        }

        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data Kamar Hotel berhasil dihapus!');
    }

    // Export Laporan PDF
    public function exportPdf()
    {
        $kamars = Kamar::all();
        $pdf = Pdf::loadView('backend.kamar.pdf', compact('kamars'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('Laporan_Data_Kamar_Hotel_2510117009.pdf');
    }
}