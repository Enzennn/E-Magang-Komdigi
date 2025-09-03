<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengajuanMagang;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function dashboard()
    {
        // Statistik dashboard
        $stats = [
            'total_pengajuan' => PengajuanMagang::count(),
            'pending' => PengajuanMagang::where('status', 'pending')->count(),
            'disetujui' => PengajuanMagang::where('status', 'disetujui')->count(),
            'ditolak' => PengajuanMagang::where('status', 'ditolak')->count(),
            'total_pelamar' => User::where('role', 'pelamar')->count(),
        ];

        // Pengajuan terbaru
        $pengajuanTerbaru = PengajuanMagang::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Pengajuan pending
        $pengajuanPending = PengajuanMagang::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'pengajuanTerbaru', 'pengajuanPending'));
    }
}