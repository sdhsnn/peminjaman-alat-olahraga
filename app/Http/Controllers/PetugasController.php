<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;

class PetugasController extends Controller
{
    public function index() 
    {
        return view ('petugas.dashboard');
    }

    public function menyetujuiPeminjaman() 
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])
                    ->where('status', 'pending')
                    ->latest()
                    ->get();

        return view('petugas.menyetujui_pinjam', compact('peminjamans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Jika disetujui, kurangi stok alat
        if ($request->status == 'disetujui') {
            $alat = $peminjaman->alat;
            if ($alat->stok_tersedia < $peminjaman->jumlah) {
                return back()->with('error', 'Stok alat tidak cukup untuk menyetujui permintaan ini.');
            }
            $alat->decrement('stok_tersedia', $peminjaman->jumlah);
        }

        $peminjaman->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status peminjaman berhasil diperbarui!');
    }

    public function menyetujuiPengembalian() 
    {
        return view ('petugas.menyetujui_kembali');
    }

    public function cetakLaporan() 
    {
        return view ('petugas.laporan');
    }
}
