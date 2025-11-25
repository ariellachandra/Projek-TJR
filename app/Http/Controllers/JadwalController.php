<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Ruang;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $query = Jadwal::with('ruang'); 
        $jadwals = $query->latest()->paginate(10);
        return view('jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $ruangs = Ruang::all();
        return view('jadwal.create', compact('ruangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'hari'        => 'required|string',
            'jam'         => 'required|string',
            'ruang_id'    => 'required|exists:ruangs,id',
        ]);

        Jadwal::create([
            'mata_kuliah' => $request->mata_kuliah,
            'hari'        => $request->hari,
            'jam'         => $request->jam,
            'ruang_id'    => $request->ruang_id,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = Jadwal::with('ruang')->findOrFail($id);
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $ruangs = Ruang::all();
        return view('jadwal.edit', compact('jadwal', 'ruangs'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'hari'        => 'required|string',
            'jam'         => 'required|string',
            'ruang_id'    => 'required|exists:ruangs,id',
        ]);

        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update([
            'mata_kuliah' => $request->mata_kuliah,
            'hari'        => $request->hari,
            'jam'         => $request->jam,
            'ruang_id'    => $request->ruang_id,
        ]);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
