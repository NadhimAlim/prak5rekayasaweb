<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(Request $request)
    {
        // Validasi Formulir
        $request->validate([
            'name' => 'required|min:3|max:50',
            'nim' => 'required|unique:contacts,nim|between:8,15', // panjang 8 hingga 15 digit
            'email' => 'required|email|unique:contacts,email',
            'fakultas' => 'required|max:100',
            'prodi' => 'required|max:100', // berupa teks minimal 3 dan 100 karakter
            'message' => 'required|min:10',
        ]);

        // Simpan ke Database
        Contact::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'fakultas' => $request->fakultas,
            'prodi' => $request->prodi,
            'message' => $request->message,
        ]);

        // Simpan flash message ke session
        return redirect()->route('contact.create')->with('success', 'Pesan berhasil dikirim!');
    }
}