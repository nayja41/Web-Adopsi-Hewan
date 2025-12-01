<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Str; // tambahkan di atas
use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }



public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $path = null;
    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('blog', 'public');
    }

    Blog::create([
        'judul' => $validated['judul'],
        'slug' => Str::slug($validated['judul']), // ✅ buat slug otomatis
        'isi' => $validated['isi'],
        'gambar' => $path,
    ]);

    return redirect()->route('admin.blog.index')->with('success', 'Artikel berhasil ditambahkan!');
}



    public function edit(Blog $blog)
    {
        return view('admin.blog.edit', compact('blog'));
    }

   public function update(Request $request, Blog $blog)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only('judul', 'isi');

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('blog', 'public');
    }

    $blog->update($data);

    return redirect()->route('admin.blog.index')->with('success', 'Artikel blog berhasil diperbarui!');
}


    public function destroy(Blog $blog)
    {
        $blog->delete();
        return back()->with('success', 'Artikel blog berhasil dihapus!');
    }
}