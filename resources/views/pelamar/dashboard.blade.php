@extends('layouts.app')

@section('title', 'Dashboard Pelamar')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0">
                    <i class="bi bi-house-door me-2"></i>
                    Dashboard Pelamar
                </h2>
                <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>
            <div>
                @if($canCreatePengajuan)
                    <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        Ajukan Magang Baru 
                        @if($latestPengajuanStatus === 'ditolak')
                            <span class="badge bg-warning text-dark ms-1">Ajukan Ulang</span>
                        @else
                            {{-- <span class="badge bg-light text-dark ms-1">{{ $sisaKuota }} kuota tersisa</span> --}}
                            <span class="badge bg-light text-dark ms-1"></span>
                        @endif
                    </a>
                @else
                    <button class="btn btn-secondary" disabled title="{{ $cannotCreateReason }}">
                        <i class="bi bi-x-circle me-2"></i>
                        @if(strpos($cannotCreateReason, 'Kuota') !== false)
                            Kuota Habis
                        @elseif(strpos($cannotCreateReason, 'pending') !== false)
                            Sedang Diproses
                        @elseif(strpos($cannotCreateReason, 'disetujui') !== false)
                            Sudah Disetujui
                        @else
                            Tidak Dapat Mengajukan
                        @endif
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Status Alert -->
@if($latestPengajuanStatus === 'ditolak')
    <div class="alert alert-warning mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle me-3"></i>
            <div>
                <strong>Pengajuan Terakhir Ditolak</strong>
                <p class="mb-0">Anda dapat mengajukan ulang dengan memperbaiki dokumen atau informasi yang diperlukan.</p>
            </div>
        </div>
    </div>
@elseif($latestPengajuanStatus === 'disetujui')
    <div class="alert alert-success mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle me-3"></i>
            <div>
                <strong>Selamat! Pengajuan Anda Disetujui</strong>
                <p class="mb-0">Program magang Anda telah disetujui. Anda tidak dapat mengajukan magang lagi.</p>
            </div>
        </div>
    </div>
@elseif($latestPengajuanStatus === 'pending')
    <div class="alert alert-info mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-clock me-3"></i>
            <div>
                <strong>Pengajuan Sedang Diproses</strong>
                <p class="mb-0">Pengajuan Anda sedang ditinjau. Mohon tunggu konfirmasi dari admin.</p>
            </div>
        </div>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    {{-- <div class="col-lg-3 col-md-6">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Pengajuan</h6>
                        <h2 class="mb-0">{{ $totalPengajuan }}/5</h2>
                        <small class="opacity-75">{{ $sisaKuota }} kuota tersisa</small>
                    </div>
                    <div class="opacity-75">
                        <i class="bi bi-file-earmark-text" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    
    <div class="col-lg-4 col-md-6">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Menunggu Review</h6>
                        <h2 class="mb-0">{{ $pengajuanPending }}</h2>
                    </div>
                    <div class="opacity-75">
                        <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Disetujui</h6>
                        <h2 class="mb-0">{{ $pengajuanDisetujui }}</h2>
                    </div>
                    <div class="opacity-75">
                        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-6">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Ditolak</h6>
                        <h2 class="mb-0">{{ $pengajuanDitolak }}</h2>
                    </div>
                    <div class="opacity-75">
                        <i class="bi bi-x-circle" style="font-size: 2rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-info-circle me-2"></i>
                        Program Magang
                    </a>
                    @if($canCreatePengajuan)
                        <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>
                            @if($latestPengajuanStatus === 'ditolak')
                                Ajukan Ulang
                                <span class="badge bg-warning text-dark ms-2">Coba Lagi</span>
                            @else
                                Ajukan Magang
                                {{-- <span class="badge bg-light text-dark ms-2">{{ $sisaKuota }} tersisa</span> --}}
                                <span class="badge bg-light text-dark ms-2"></span>
                            @endif
                        </a>
                    @else
                        <button class="btn btn-secondary" disabled title="{{ $cannotCreateReason }}">
                            <i class="bi bi-x-circle me-2"></i>
                            @if(strpos($cannotCreateReason, 'Kuota') !== false)
                                Kuota Habis
                            @elseif(strpos($cannotCreateReason, 'pending') !== false)
                                Sedang Diproses
                            @elseif(strpos($cannotCreateReason, 'disetujui') !== false)
                                Sudah Disetujui
                            @else
                                Tidak Tersedia
                            @endif
                        </button>
                    @endif
                    <a href="{{ route('pengajuan.riwayat') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Pengajuan
                    </a>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-info">
                        <i class="bi bi-person-gear me-2"></i>
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Applications -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Pengajuan Terbaru
                </h5>
                <a href="{{ route('pengajuan.riwayat') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @if($pengajuanTerbaru->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Pengajuan</th>
                                    <th>Nama</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pengajuanTerbaru as $pengajuan)
                                <tr>
                                    <td>
                                        <small class="text-muted">{{ $pengajuan->nomor_pengajuan }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $pengajuan->nama_lengkap }}</strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $pengajuan->created_at->format('d M Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $pengajuan->status_color }}">
                                            {{ $pengajuan->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('pengajuan.show', $pengajuan->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-2">Belum Ada Pengajuan</h5>
                        <p class="text-muted">Mulai dengan mengajukan magang pertama Anda!</p>
                        <div class="mb-3">
                            {{-- <span class="badge bg-info">Kuota: {{ $sisaKuota }}/5 tersisa</span> --}}
                        </div>
                        @if($sisaKuota > 0)
                            <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>
                                Ajukan Magang Sekarang
                            </a>
                        @else
                            <button class="btn btn-secondary" disabled>
                                <i class="bi bi-x-circle me-2"></i>
                                Kuota Pengajuan Habis
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Information Panel -->
{{-- <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Penting
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Informasi Kuota Pengajuan
                        </h6>
                        <div class="alert alert-light border">
                                                         <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h6 class="mb-1">Kuota Pengajuan: {{ $totalPengajuan }}/5</h6>
                                    <p class="mb-0 text-muted">{{ $sisaKuota }} kuota tersisa</p>
                                </div>
                                <div class="col-md-4">
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar 
                                            @if($sisaKuota <= 1) bg-danger
                                            @elseif($sisaKuota <= 2) bg-warning  
                                            @else bg-success
                                            @endif" 
                                             style="width: {{ ($totalPengajuan/5)*100 }}%">
                                            {{ $totalPengajuan }}/5
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="text-primary mt-3">
                            <i class="bi bi-check-circle me-2"></i>
                            Tips Pengajuan Magang
                        </h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Pastikan CV dan surat pengantar sudah lengkap
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Isi data pribadi dengan benar dan lengkap
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Upload file dalam format yang benar (PDF/DOC)
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Periksa kembali data sebelum submit
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                <strong class="text-danger">Maksimal 5x pengajuan per akun!</strong>
                            </li>
                            <li class="mb-0">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                <strong class="text-info">Pengajuan ulang hanya bisa dilakukan jika status ditolak</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">
                            <i class="bi bi-clock me-2"></i>
                            Proses Review
                        </h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Review pengajuan: 1-3 hari kerja
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Notifikasi hasil via email
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Cek status di halaman riwayat
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-arrow-right text-muted me-2"></i>
                                Hubungi admin jika ada pertanyaan
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection 