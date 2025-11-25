<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Ruang::query();
        $ruangs = $query->paginate(10);
        return view('ruang.index', compact('ruangs'));
    }

    public function create()
    {
        return view('ruang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'lokasi' => 'nullable|string',
        ]);

        Ruang::create([
            'nama_ruang' => $request->nama_ruang,
            'lokasi' => $request->lokasi,
        ]);

        return redirect()->route('ruang.index')->with('success', 'Ruang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $ruang = Ruang::findOrFail($id);
        return view('ruang.edit', compact('ruang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'lokasi' => 'nullable|string',
        ]);

        $ruang = Ruang::findOrFail($id);
        $ruang->update($request->only(['nama_ruang','lokasi']));
        return redirect()->route('ruang.index')->with('success','Ruang diperbarui.');
    }

    public function destroy($id)
    {
        $ruang = Ruang::findOrFail($id);
        $ruang->delete();
        return redirect()->route('ruang.index')->with('success','Ruang dihapus.');
    }
}
