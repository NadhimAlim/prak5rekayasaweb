<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan daftar semua mahasiswa.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    /**
     * Menampilkan form untuk menambah mahasiswa baru.
     */
    public function create()
    {
        return view('mahasiswas.create');
    }

    /**
     * Menyimpan data mahasiswa baru ke database.
     */
    public function store(Request $request)
    {
        // 1. Validasi input (Sesuaikan persis dengan name yang ada di <form> create)
        $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required|unique:mahasiswas,nim',
            'email' => 'required|email|unique:mahasiswas,email',
        ]);

        // 2. Menyimpan ke database
        Mahasiswa::create([
            'nama'  => $request->nama,
            'nim'   => $request->nim,
            'email' => $request->email,
        ]);

        // 3. Kembali ke halaman utama mahasiswa dengan pesan sukses
        return redirect()->route('mahasiswas.index')->with('success', 'Data Mahasiswa berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail seorang mahasiswa (Opsional).
     */
    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswas.show', compact('mahasiswa'));
    }

    /**
     * Menampilkan form untuk mengedit data mahasiswa.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswas.edit', compact('mahasiswa'));
    }

    /**
     * Memperbarui data mahasiswa di database.
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'email' => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
        ]);

        $mahasiswa->update([
            'nama'  => $request->nama,
            'nim'   => $request->nim,
            'email' => $request->email,
        ]);

        return redirect()->route('mahasiswas.index')->with('success', 'Data Mahasiswa berhasil diperbarui.');
    }

    /**
     * Menghapus data mahasiswa dari database.
     */
    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswas.index')->with('success', 'Data Mahasiswa berhasil dihapus.');
    }
}