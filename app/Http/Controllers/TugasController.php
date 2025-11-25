<?php
namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TugasController extends Controller
{
    public function index(Request $request)
    {
        $query = Tugas::where('user_id', Auth::id());

        if ($request->has('status')) {
        $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%$search%");
        }

        $tugas = $query->latest()->paginate(5);

        return view('tugas.index', compact('tugas'));
    }

    public function create()
    {
        return view('tugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'nullable|date',
        ]);

        Tugas::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $tugas = Tugas::findOrFail($id);
        return view('tugas.show', compact('tugas'));
    }

    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        return view('tugas.edit', compact('tugas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'deadline' => 'nullable|date',
            'status' => 'in:pending,selesai',
        ]);

        $tugas = Tugas::findOrFail($id);
        $tugas->update($request->only(['judul','deskripsi','deadline','status']));
        return redirect()->route('tugas.index')->with('success','Tugas diperbarui.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();
        return redirect()->route('tugas.index')->with('success','Tugas dihapus.');
    }
}
