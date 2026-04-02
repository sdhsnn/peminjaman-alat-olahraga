<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index() 
    {
        return view ('petugas.dashboard');
    }

    public function menyetujuiPeminjaman() 
    {
        return view ('petugas.menyetujui_pinjam');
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
