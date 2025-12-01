<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adopsi;
use Illuminate\Http\Request;
use App\Models\Hewan;

class AdopsiController extends Controller
{
    public function index()
    {
        $pengajuan = Adopsi::latest()->get();
        return view('admin.adopsi.index', compact('pengajuan'));
    }

 public function verifikasi(Request $request, $id)
{
    $pengajuan = Adopsi::findOrFail($id);
    $pengajuan->status = $request->action; // 'disetujui' atau 'ditolak'
   $pengajuan->save();
   $hewan_id = $pengajuan->hewan_id;
    
   if ($request->action === 'disetujui') {
       $hewan = Hewan::find($hewan_id);
        $hewan->status = 'sudah diadopsi';
        $hewan->save();
   } elseif ($request->action === 'ditolak') {
       $hewan = Hewan::find($hewan_id);
       $hewan->status = 'tersedia';
       $hewan->save();
   }    



  return back()->with('success', 'Status pengajuan berhasil diperbarui.');
}
public function destroy($id)
{
    // cari data berdasarkan id
    $adopsi = Adopsi::findOrFail($id);

    // hapus data
    $adopsi->delete();

    // redirect kembali dengan pesan sukses
    return redirect()->back()->with('success', 'Pengajuan adopsi berhasil dihapus.');
}


//public function verifikasi(Request $request, $id)
//{
//    $adopsi = Adopsi::findOrFail($id);

  //  if ($request->action == 'disetujui') {
  //      $adopsi->status = 'disetujui';
  //      $message = 'Pengajuan adopsi telah disetujui!';
  //  } elseif ($request->action == 'ditolak') {
   //     $adopsi->status = 'ditolak';
    //    $message = 'Pengajuan adopsi telah ditolak.';
   // }

   // $adopsi->save();

   // return redirect()->back()->with('success', $message);
//}

}