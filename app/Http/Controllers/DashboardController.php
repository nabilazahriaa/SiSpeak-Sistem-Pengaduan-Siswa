<?php

namespace App\Http\Controllers;
use App\Models\Pengaduan;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalPengaduan = \App\Models\Pengaduan::count();
        $menunggu = \App\Models\Pengaduan::whereIn('status', ['baru', 'menunggu'])->count();
        $diproses = \App\Models\Pengaduan::where('status', 'diproses')->count();
        $selesai = \App\Models\Pengaduan::where('status', 'selesai')->count();

        $pengaduans = \App\Models\Pengaduan::with(['user', 'kategori'])
                        ->latest()
                        ->take(7)
                        ->get();

        return view('dashboard.admin', compact('totalPengaduan', 'menunggu', 'diproses', 'selesai', 'pengaduans'));
    }
}
