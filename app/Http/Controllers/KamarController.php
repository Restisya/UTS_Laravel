<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    // Menampilkan daftar kamar dengan fitur pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kamars = Kamar::when($search, function($query, $search) {
            return $query->where('Nama_kamar', 'like', "%{$search}%");
        })->paginate(5);

        return view('kamar.index', compact('kamars', 'search'));
    }

    // Form tambah
    public function create()
    {
        return view('kamar.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'Nama_kamar' => 'required',
            'Status_kamar' => 'required',
            'Harga' => 'required|numeric',
            'kapasitas' => 'required',
        ]);

        Kamar::create($request->all());
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    // Update data
    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'Nama_kamar' => 'required',
            'Status_kamar' => 'required',
            'Harga' => 'required|numeric',
            'kapasitas' => 'required',
        ]);

        $kamar->update($request->all());
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Hapus data
   public function destroy($id)
{
    $kamar = Kamar::findOrFail($id);

    // Cek apakah kamar masih ada di reservasi
    if ($kamar->reservasi()->count() > 0) {
        return redirect()->route('kamar.index')
                         ->with('error', 'Kamar ini tidak bisa dihapus karena masih digunakan di reservasi.');
    }

    $kamar->delete();

    return redirect()->route('kamar.index')
                     ->with('success', 'Kamar berhasil dihapus.');
}
}
