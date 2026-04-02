<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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
        return view ('admin.kelola_user');
    }

    public function alat()
    {
        return view ('admin.alat');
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
