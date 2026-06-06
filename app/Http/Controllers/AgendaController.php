<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::where('user_id', auth()->id())
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal', 'desc')
            ->get();
        return view('userPage.components.agenda', compact('agendas'));
    }

    public function buatAgenda(Request $request)
    {
        // dd(request()->all());
        $data = $request->validate([
            'nama_agenda' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'deskripsi' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();

        Agenda::create($data);

        return redirect()->back()->with('success', 'Agenda berhasil dibuat.');
    }

    public function hapus($id)
    {
        $agenda = Agenda::where('user_id', auth()->id())->findOrFail($id);

        $agenda->delete();

        return redirect()->back()->with('success', 'Agenda berhasil dihapus.');
    }
}
