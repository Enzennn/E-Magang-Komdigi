<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengajuanMagang;
use App\Models\User;
use App\Mail\PengajuanDisetujui;
use App\Mail\PengajuanDitolak;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PengajuanController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = PengajuanMagang::with(['user', 'admin']);

        // Filter berdasarkan status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        // Pencarian berdasarkan nama, email, atau nomor pengajuan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_pengajuan', 'LIKE', "%{$search}%")
                    ->orWhere('email_aktif', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                    });
            });
        }

        $pengajuanList = $query->orderBy('created_at', 'desc')->paginate(15);

        // Untuk filter
        $statusOptions = [
            'semua' => 'Semua Status',
            'pending' => 'Menunggu Review',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak'
        ];

        return view('admin.pengajuan.index', compact('pengajuanList', 'statusOptions', 'request'));
    }

    public function show($id)
    {
        $pengajuan = PengajuanMagang::with(['user', 'admin'])->findOrFail($id);

        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:1000'
        ]);

        $pengajuan = PengajuanMagang::findOrFail($id);

        if ($pengajuan->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        // Update status pengajuan
        $pengajuan->approve(Auth::id(), $request->catatan_admin);

        // Kirim email notifikasi
        try {
            Mail::to($pengajuan->user->email)->send(new PengajuanDisetujui($pengajuan));
        } catch (\Exception $e) {
            // Log error jika email gagal kirim, tapi tetap lanjutkan proses
            Log::error('Failed to send approval email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pengajuan berhasil disetujui dan email notifikasi telah dikirim ke pelamar.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000'
        ], [
            'catatan_admin.required' => 'Catatan admin wajib diisi untuk penolakan'
        ]);

        $pengajuan = PengajuanMagang::findOrFail($id);

        if ($pengajuan->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        // Update status pengajuan
        $pengajuan->reject(Auth::id(), $request->catatan_admin);

        // Kirim email notifikasi
        try {
            Mail::to($pengajuan->user->email)->send(new PengajuanDitolak($pengajuan));
        } catch (\Exception $e) {
            // Log error jika email gagal kirim, tapi tetap lanjutkan proses
            Log::error('Failed to send rejection email: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pengajuan berhasil ditolak dan email notifikasi telah dikirim ke pelamar.');
    }

    public function downloadDocument($id, $type)
    {
        $pengajuan = PengajuanMagang::findOrFail($id);

        $path = null;
        $filename = null;

        if ($type === 'cv' && $pengajuan->file_cv) {
            $path = $pengajuan->file_cv;
            $filename = 'CV_' . $pengajuan->nama_lengkap . '.pdf';
        } elseif ($type === 'surat' && $pengajuan->file_surat_pengantar) {
            $path = $pengajuan->file_surat_pengantar;
            $filename = 'Surat_Pengantar_' . $pengajuan->nama_lengkap . '.pdf';
        }

        if ($path && Storage::disk('public')->exists($path)) {
            return response()->download(storage_path('app/public/' . $path), $filename);
        }

        return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
    }
}