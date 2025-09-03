<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengajuanMagang;

class PelamarController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:pelamar']);
    }

    public function dashboard()
    {
        $user = Auth::user();

        // Statistik pengajuan pelamar
        $totalPengajuan = PengajuanMagang::where('user_id', $user->id)->count();
        $pengajuanPending = PengajuanMagang::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
        $pengajuanDisetujui = PengajuanMagang::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->count();
        $pengajuanDitolak = PengajuanMagang::where('user_id', $user->id)
            ->where('status', 'ditolak')
            ->count();

        // Pengajuan terbaru
        $pengajuanTerbaru = PengajuanMagang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Hitung sisa kuota pengajuan
        $sisaKuota = 5 - $totalPengajuan;

        // Cek apakah user bisa membuat pengajuan baru
        $latestPengajuan = PengajuanMagang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $canCreatePengajuan = true;
        $cannotCreateReason = null;
        $latestPengajuanStatus = $latestPengajuan ? $latestPengajuan->status : null;

        // Cek kuota
        if ($sisaKuota <= 0) {
            $canCreatePengajuan = false;
            $cannotCreateReason = 'Kuota pengajuan sudah habis (5/5)';
        }
        // Cek status pengajuan terakhir
        elseif ($latestPengajuan) {
            if ($latestPengajuan->status === 'pending') {
                $canCreatePengajuan = false;
                $cannotCreateReason = 'Masih ada pengajuan yang sedang diproses';
            } elseif ($latestPengajuan->status === 'disetujui') {
                $canCreatePengajuan = false;
                $cannotCreateReason = 'Pengajuan sudah disetujui, tidak dapat mengajukan lagi';
            }
            // Jika status 'ditolak', user boleh mengajukan lagi
        }

        return view('pelamar.dashboard', compact(
            'totalPengajuan',
            'pengajuanPending',
            'pengajuanDisetujui',
            'pengajuanDitolak',
            'pengajuanTerbaru',
            'sisaKuota',
            'canCreatePengajuan',
            'cannotCreateReason',
            'latestPengajuanStatus'
        ));
    }
}