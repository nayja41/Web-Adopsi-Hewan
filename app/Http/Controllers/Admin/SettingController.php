<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Ambil data setting dari file config atau session
        $settings = [
            'site_name' => config('app.name', 'AdopsiHewan.ID'),
            'contact_email' => 'info@adopsihewan.id',
            'contact_phone' => '(021) 1234-5678',
            'address' => 'Jl. Hewan Bahagia No. 123, Jakarta',
        ];

        return view('admin.setting.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'site_name' => 'required|string|max:100',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|string|max:20',
            'address' => 'required|string',
        ]);

        // Untuk PKL, simpan ke session (atau ke file config)
        session([
            'site_name' => $request->site_name,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}