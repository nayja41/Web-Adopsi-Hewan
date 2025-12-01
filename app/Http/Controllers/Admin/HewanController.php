<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    public function index()
    {
        $hewan = Hewan::latest()->get();
        return view('admin.hewan.index', compact('hewan'));
    }

    public function create()
    {
        return view('admin.hewan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:Kucing,Anjing,Kelinci,Hamster',
            'gender' => 'required|in:Jantan,Betina',    
            'ras' => 'required|string|max:100',
            'umur' => 'required|string|max:50',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'nullable|in:sudah diadopsi,tersedia',
        ]);

        // Simpan foto jika diupload (opsional untuk PKL)
        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('hewan', 'public');
        }

        Hewan::create([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'gender' => $request->gender,
            'ras' => $request->ras,
            'umur' => $request->umur,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan berhasil ditambahkan!');
    }

    public function edit(Hewan $hewan)
    {
        return view('admin.hewan.edit', compact('hewan'));
    }

    public function update(Request $request, Hewan $hewan)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:Kucing,Anjing,Kelinci,Hamster',
            'gender' => 'required|in:Jantan,Betina',
            'ras' => 'required|string|max:100',
            'umur' => 'required|string|max:50',
            'deskripsi' => 'required|string',
           'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
           'status' => 'nullable|in:sudah diadopsi,tersedia',
        ]);

        $hewan->update($request->only('nama', 'jenis', 'ras', 'umur', 'deskripsi', 'foto'));

         // Perbarui foto jika diupload
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('hewan', 'public');
            $hewan->update(['foto' => $foto]);
        }
    

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan berhasil diperbarui!');
    }

    public function destroy(Hewan $hewan)
    {
        $hewan->delete();
        return back()->with('success', 'Data hewan berhasil dihapus!');
    }



// ...

public function semua(Request $request)
{
    $query = Hewan::query();

    // Jika ada input pencarian
    if ($request->filled('q')) {
        $search = $request->q;
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('jenis', 'like', "%{$search}%")
              ->orWhere('ras', 'like', "%{$search}%");
    }

    $hewan = $query->latest()->paginate(9); // 9 per halaman agar tampil rapi di grid 3 kolom

    return view('user.hewan-semua', compact('hewan'));
}

public function updateStatus(Request $request, Hewan $hewan)
{
    $request->validate([
        'status' => 'required|in:sudah diadopsi,tersedia',
   ]);
   $hewan->update(['status' => $request->status]);
    return back()->with('success', 'Status hewan berhasil diperbarui!');
}

// HewanController.php
public function show($id)
{
    $hewan = Hewan::findOrFail($id);
    return view('user.detail', compact('hewan')); // atau nama view Anda
}
}