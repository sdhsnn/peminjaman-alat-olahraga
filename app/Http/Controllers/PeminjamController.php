<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index()
    {
        return view ('peminjam.dashboard');
    }

    public function ajukanPeminjaman()
    {
        return view ('peminjam.ajukan');
    }

    public function kembali()
    {
        return view ('peminjam.kembali');
    }
}
