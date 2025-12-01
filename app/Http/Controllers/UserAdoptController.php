<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Adopsi;


class UserAdoptController extends Controller
{
    public function dashboard()
    { 
        $user = auth();
        $user_id = $user->user()->id;
        $riwayatAdopsi = Adopsi::with('hewan')
            ->where('user_id', $user_id)
            ->get();
        return view('user.dashboard', compact('riwayatAdopsi'));
    }

    // ProfileController.php
//public function show()
//{
//    return view('user.profile', ['user' => auth()->user()]);
//}

public function update(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . auth()->id(),
        'nik' => 'required|string|max:16',
        'telepon' => 'nullable|string|max:15',
        'alamat' => 'nullable|string',
    ]);

    auth()->user()->update($request->only(['name', 'email', 'nik', 'telepon', 'alamat']));

    return redirect()->route('user.dashboard')->with('success', 'Profil berhasil diperbarui.');
}

public function show(Request $request)
{
    // Tentukan mode berdasarkan apakah ada parameter ?edit=1 di URL
    $mode = $request->has('edit') ? 'edit' : 'view';

    return view('user.dashboard', [
        'user' => auth()->user(),
        'mode' => $mode  // <-- ini yang wajib dikirim
    ]);
}
}
