<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Alat;

class AdminController extends Controller
{
    public function index()
    {
        return view ('admin.dashboard');
    }

    public function users()
    {
        /// Mengambil 10 user per halaman
        $users = User::where('role', 'peminjam')->paginate(10);
        
        // Kirim data ke view
        return view('admin.kelola_user', compact('users'));
    }

    /* ======================
       CRUD ALAT
       ====================== */

    public function alat(Request $request)
    {
        $query = Alat::query();

        if ($request->filled('search')) {
            $query->where('nama_alat', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori') && $request->kategori != 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $alats = $query->latest()->get();
        return view('admin.alat', compact('alats'));
    }

    public function storeAlat(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori' => 'required',
            'stok_total' => 'required|numeric',
            'harga_sewa' => 'required|numeric',
            'kondisi' => 'required',
            'foto' => 'nullable|image|max:2048'
        ]);

        $path = $request->hasFile('foto') ? $request->file('foto')->store('alats', 'public') : null;

        Alat::create([
            'nama_alat' => $request->nama_alat,
            'slug' => Str::slug($request->nama_alat) . '-' . Str::random(5),
            'kategori' => $request->kategori,
            'stok_total' => $request->stok_total,
            'stok_tersedia' => $request->stok_total,
            'harga_sewa' => $request->harga_sewa,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi,
            'foto' => $path,
        ]);

        return back()->with('success', 'Alat berhasil ditambah!');
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);
        
        $request->validate([
            'nama_alat' => 'required',
            'stok_total' => 'required|numeric',
            'harga_sewa' => 'required|numeric',
            'kondisi' => 'required'
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto) Storage::disk('public')->delete($alat->foto);
            $alat->foto = $request->file('foto')->store('alats', 'public');
        }

        $alat->update([
            'nama_alat' => $request->nama_alat,
            'kategori' => $request->kategori,
            'stok_total' => $request->stok_total,
            'stok_tersedia' => $request->stok_total, // Reset tersedia sesuai total baru
            'harga_sewa' => $request->harga_sewa,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Data diperbarui!');
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        $alat->delete();

        return redirect()->back()->with('success', 'Peralatan berhasil dihapus dari katalog.');
    }

    public function peminjaman()
    {
        return view ('admin.peminjaman');
    }

    public function pengembalian()
    {
        return view ('admin.pengembalian');
    }
}
