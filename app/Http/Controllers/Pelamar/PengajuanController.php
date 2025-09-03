<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\PengajuanMagang;
use App\Http\Requests\PengajuanMagangRequest;

class PengajuanController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:pelamar']);
    }

    public function index()
    {
        $user = Auth::user();

        // Hitung kuota pengajuan untuk informasi
        $totalPengajuan = PengajuanMagang::where('user_id', $user->id)->count();
        $sisaKuota = 5 - $totalPengajuan;

        // Cek apakah user bisa membuat pengajuan baru
        $latestPengajuan = PengajuanMagang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $canCreatePengajuan = true;
        $cannotCreateReason = null;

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
        }

        return view('pelamar.pengajuan.suggest-job', compact('totalPengajuan', 'sisaKuota', 'canCreatePengajuan', 'cannotCreateReason', 'latestPengajuan'));
    }

    public function create()
    {
        $user = Auth::user();

        // Cek kuota pengajuan
        $totalPengajuan = PengajuanMagang::where('user_id', $user->id)->count();
        $sisaKuota = 5 - $totalPengajuan;

        // Jika sudah mencapai batas maksimal, redirect dengan pesan error
        if ($sisaKuota <= 0) {
            return redirect()->route('pengajuan.riwayat')
                ->with('error', 'Anda telah mencapai batas maksimal pengajuan magang (5x). Tidak dapat mengajukan magang lagi.');
        }

        // Cek apakah user bisa mengajukan berdasarkan status pengajuan terakhir
        $latestPengajuan = PengajuanMagang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($latestPengajuan) {
            if ($latestPengajuan->status === 'pending') {
                return redirect()->route('pengajuan.riwayat')
                    ->with('error', 'Anda masih memiliki pengajuan yang sedang diproses. Tunggu hingga selesai sebelum mengajukan yang baru.');
            }

            if ($latestPengajuan->status === 'disetujui') {
                return redirect()->route('pengajuan.riwayat')
                    ->with('error', 'Pengajuan magang Anda sudah disetujui. Anda tidak dapat mengajukan magang lagi.');
            }
        }

        return view('pelamar.pengajuan.create', compact('sisaKuota', 'totalPengajuan', 'latestPengajuan'));
    }

    public function store(PengajuanMagangRequest $request)
    {
        try {
            $user = Auth::user();

            // Cek apakah user sudah mencapai batas maksimal pengajuan (5x)
            $totalPengajuan = PengajuanMagang::where('user_id', $user->id)->count();
            if ($totalPengajuan >= 5) {
                return redirect()->back()
                    ->with('error', 'Anda telah mencapai batas maksimal pengajuan magang (5x). Tidak dapat mengajukan magang lagi.');
            }

            // Cek apakah user bisa mengajukan berdasarkan status pengajuan terakhir
            $latestPengajuan = PengajuanMagang::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($latestPengajuan) {
                if ($latestPengajuan->status === 'pending') {
                    return redirect()->back()
                        ->with('error', 'Anda masih memiliki pengajuan yang sedang diproses. Tunggu hingga selesai sebelum mengajukan yang baru.');
                }

                if ($latestPengajuan->status === 'disetujui') {
                    return redirect()->back()
                        ->with('error', 'Pengajuan magang Anda sudah disetujui. Anda tidak dapat mengajukan magang lagi.');
                }

                // Jika status 'ditolak', user boleh mengajukan lagi
            }

            // Generate nomor pengajuan unik
            $nomorPengajuan = 'MAG-' . date('Ymd') . '-' . str_pad(PengajuanMagang::count() + 1, 4, '0', STR_PAD_LEFT);

            // Upload CV
            $cvPath = null;
            if ($request->hasFile('file_cv')) {
                $cvFile = $request->file('file_cv');
                $cvName = time() . '_cv_' . $user->id . '.' . $cvFile->getClientOriginalExtension();
                $cvPath = $cvFile->storeAs('documents/cv', $cvName, 'public');
            }

            // Upload Surat Pengantar
            $suratPath = null;
            if ($request->hasFile('file_surat_pengantar')) {
                $suratFile = $request->file('file_surat_pengantar');
                $suratName = time() . '_surat_' . $user->id . '.' . $suratFile->getClientOriginalExtension();
                $suratPath = $suratFile->storeAs('documents/surat', $suratName, 'public');
            }

            // Simpan pengajuan
            $pengajuan = PengajuanMagang::create([
                'user_id' => $user->id,
                'nomor_pengajuan' => $nomorPengajuan,
                'nama_lengkap' => $request->nama_lengkap,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat_lengkap' => $request->alamat_lengkap,
                'nomor_telepon' => $request->nomor_telepon,
                'email_aktif' => $request->email_aktif,
                'nomor_identitas' => $request->nomor_identitas,
                'file_cv' => $cvPath,
                'file_surat_pengantar' => $suratPath,
                'status' => 'pending',
            ]);

            return redirect()->route('pengajuan.riwayat')
                ->with('success', 'Pengajuan magang berhasil dikirim! Kami akan meninjau aplikasi Anda dalam 1-3 hari kerja.');

        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database errors
            Log::error('Database error during pengajuan submission: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan database. Silakan coba lagi atau hubungi administrator.')
                ->withInput();
        } catch (\Illuminate\Http\Exceptions\PostTooLargeException $e) {
            // Handle file upload too large
            return redirect()->back()
                ->with('error', 'File yang diupload terlalu besar. Pastikan ukuran file sesuai ketentuan.')
                ->withInput();
        } catch (\Exception $e) {
            // Handle general errors with more specific logging
            Log::error('Error during pengajuan submission: ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengirim pengajuan. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function riwayat()
    {
        $user = Auth::user();
        $pengajuanList = PengajuanMagang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Hitung total pengajuan dan sisa kuota
        $totalPengajuan = PengajuanMagang::where('user_id', $user->id)->count();
        $sisaKuota = 5 - $totalPengajuan;

        // Cek apakah user bisa membuat pengajuan baru
        $latestPengajuan = PengajuanMagang::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();

        $canCreatePengajuan = true;
        $cannotCreateReason = null;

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
        }

        return view('pelamar.pengajuan.riwayat', compact('pengajuanList', 'totalPengajuan', 'sisaKuota', 'canCreatePengajuan', 'cannotCreateReason', 'latestPengajuan'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $pengajuan = PengajuanMagang::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

        return view('pelamar.pengajuan.show', compact('pengajuan'));
    }

    public function downloadDocument($id, $type)
    {
        $user = Auth::user();
        $pengajuan = PengajuanMagang::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();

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