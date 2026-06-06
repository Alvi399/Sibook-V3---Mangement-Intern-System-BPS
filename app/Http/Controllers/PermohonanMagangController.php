<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\PermohonanMagang;

class PermohonanMagangController extends Controller
{
    public function index()
    {
        return Inertia::render('PermohonanMagang');
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama' => 'required|string|max:255',
            'asal_universitas' => 'required|string|max:255',
            'program_studi' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'link_cv' => 'required|url',
            'link_proposal' => 'required|url',
        ]);

        PermohonanMagang::create($validasi);

        return redirect()->back()->with('success', 'Permohonan magang berhasil dikirim. Silakan tunggu informasi lebih lanjut via WhatsApp/Email.');
    }
}
