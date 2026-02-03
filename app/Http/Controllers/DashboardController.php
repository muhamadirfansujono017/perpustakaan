<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();
        $totalBuku = Buku::count();
        
        // If user is Anggota, count only their peminjaman
        if (Auth::user()->role === 'Anggota') {
            $anggota = Anggota::where('user_id', Auth::user()->id)->first();
            if ($anggota) {
                $totalPeminjaman = Peminjaman::where('anggota_id', $anggota->id)->count();
            } else {
                $totalPeminjaman = 0;
            }
        } else {
            // For other roles, count all peminjaman
            $totalPeminjaman = Peminjaman::count();
        }
        
        return view('dashboard', compact('totalAnggota', 'totalBuku', 'totalPeminjaman'));
    }
}
