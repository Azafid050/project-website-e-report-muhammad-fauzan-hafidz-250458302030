<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Get total laporan count
        $totalLaporan = Laporan::count();
        
        // Get laporan by status
        $laporanDiproses = Laporan::where('status', 'proses')->count();
        $laporanSelesai = Laporan::where('status', 'selesai')->count();
        
        // Get recent laporans for display
        $recentLaporans = Laporan::with('pelapor')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalLaporan',
            'laporanDiproses', 
            'laporanSelesai',
            'recentLaporans'
        ));
    }
}

