<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'content' => 'required|string',
        ]);

        Testimonial::create([
            'name' => $request->name,
            'city' => $request->city,
            'content' => $request->content,
            'initials' => strtoupper(substr($request->name, 0, 1)),
            
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'content' => 'required|string',
        ]);

        $testimonial->update([
            'name' => $request->name,
            'city' => $request->city,
            'content' => $request->content,
            'initials' => strtoupper(substr($request->name, 0, 1)),
         
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}