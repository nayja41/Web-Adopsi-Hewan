<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Hewan;
use App\Models\Adopsi;
use Illuminate\Http\Request;
use App\Models\User; // jika pakai auth

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalHewan' => Hewan::count(),
            'pengajuanMenunggu' => Adopsi::where('status', 'menunggu')->count(),
            'adopsiDisetujui' => Adopsi::where('status', 'disetujui')->count(),
            'totalBlog' => Blog::count(),
            'recentAdopsi' => Adopsi::latest()->take(5)->get(),
        ]);
    }

}