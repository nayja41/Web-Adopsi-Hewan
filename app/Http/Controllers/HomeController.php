<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Hewan;
use App\Models\Adopsi;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    // Halaman utama: daftar hewan
  public function index()
    {
        // Ambil data hewan (misalnya yang tersedia untuk diadopsi)
        $hewan = Hewan::where('status', 'tersedia')->latest()->get();

        // Ambil testimoni (jika sudah kamu buat)
         $testimonials = Testimonial::latest()->get(); // ← tanpa where('is_active', true)
         $faqs = Faq::orderBy('sort_order')->get();

        // Kirim kedua variabel ke view
        return view('user.home', compact('hewan', 'testimonials', 'faqs'));
    }
    // Halaman detail hewan
    public function show($id)
    {
        $hewan = Hewan::findOrFail($id);
        return view('user.detail', compact('hewan'));
    }

    // Ajukan adopsi
    public function ajukanAdopsi(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
             'nik' => 'required|string|max:16',
            'alamat' => 'required|string', 
            'telepon' => 'required|string',
        ]);

        // Ambil nama hewan dari database
        $hewan = Hewan::findOrFail($id);

        Adopsi::create([
            'hewan_id' => $id,
            'user_id' => auth()->id(), 
            'nama' => $request->nama,
            'email' => $request->email,
             'nik' => $request->nik,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
          //  'status' => 'pending',
            'hewan_nama' => $hewan->nama, // Ambil nama dari database
           'status' => 'menunggu',
           // 'id_user' => Auth::user()->id, // Simpan ID user yang mengajukan
        ]);

        return back()->with('success', 'Pengajuan adopsi berhasil dikirim! Admin akan segera memverifikasi.');
    }

    // Halaman statis (about, gallery, kontak)
    public function showPage(Request $request)
    {
        $hewan = Hewan::all(); // Ambil dari database

        $routeName = $request->route()->getName();
        $page = match($routeName) {
            'about' => 'about',
            'gallery' => 'gallery',
            
            default => 'home'
        };

        return view('user.home', compact('hewan', 'page'));
    }
}