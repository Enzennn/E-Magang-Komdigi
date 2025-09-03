@extends('layouts.app')

@section('title', 'Program Magang KOMDIGI')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0">
                    {{-- <i class="bi bi-building me-2"></i> --}}
                    Program Magang KOMDIGI
                </h2>
                <p class="text-muted mb-0">Bergabunglah dengan program magang Kementerian Komunikasi dan Digital</p>
            </div>
            <div>
                @if($canCreatePengajuan)
                    <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        @if($latestPengajuan && $latestPengajuan->status === 'ditolak')
                            Ajukan Ulang
                            <span class="badge bg-warning text-dark ms-1">Coba Lagi</span>
                        @else
                            Ajukan Magang
                            {{-- <span class="badge bg-light text-dark ms-1">{{ $sisaKuota }}/5</span> --}}
                            <span class="badge bg-light text-dark ms-1"></span>
                        @endif
                    </a>
                @else
                    <button class="btn btn-secondary" disabled title="{{ $cannotCreateReason }}">
                        <i class="bi bi-x-circle me-2"></i>
                        @if(strpos($cannotCreateReason, 'Kuota') !== false)
                            Kuota Habis (5/5)
                        @elseif(strpos($cannotCreateReason, 'pending') !== false)
                            Sedang Diproses
                        @elseif(strpos($cannotCreateReason, 'disetujui') !== false)
                            Sudah Disetujui
                        @else
                            Tidak Dapat Daftar
                        @endif
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Program Information -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header bg-gradient" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-star me-2"></i>
                    Program Magang Kementerian Komunikasi dan Digital
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-8">
                        <h6 class="text-primary mb-3">Program Magang KOMDIGI</h6>
                        <p class="mb-4">
                            Program Magang KOMDIGI adalah kesempatan emas bagi mahasiswa untuk mendapatkan pengalaman kerja yang berharga dan sertifikat di bidang teknologi informasi dan komunikasi. Program ini dirancang untuk memberikan wawasan praktis dalam digitalisasi pemerintahan dan transformasi digital Indonesia.
                        </p>
                        
                        {{-- <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-primary">Bidang Pembelajaran:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Pengembangan Aplikasi Digital</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Data Analytics & Business Intelligence</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Digital Marketing & Content Strategy</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>UI/UX Design</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Cybersecurity</li>
                                    <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i>Project Management</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Kegiatan Program:</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="bi bi-arrow-right text-muted me-2"></i>Proyek pengembangan sistem nyata</li>
                                    <li class="mb-2"><i class="bi bi-arrow-right text-muted me-2"></i>Workshop teknologi terkini</li>
                                    <li class="mb-2"><i class="bi bi-arrow-right text-muted me-2"></i>Mentoring one-on-one</li>
                                    <li class="mb-2"><i class="bi bi-arrow-right text-muted me-2"></i>Presentasi hasil kerja</li>
                                    <li class="mb-2"><i class="bi bi-arrow-right text-muted me-2"></i>Networking dengan profesional</li>
                                    <li class="mb-2"><i class="bi bi-arrow-right text-muted me-2"></i>Sertifikasi kompetensi</li>
                                </ul>
                            </div>
                        </div> --}}
                    </div>
                    {{-- <div class="col-lg-4">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center">
                                <i class="bi bi-award text-primary mb-3" style="font-size: 3rem;"></i>
                                <h6 class="text-primary">Informasi Program</h6>
                                <div class="text-start mt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong>Durasi:</strong>
                                        <span>2-6 bulan</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong>Lokasi:</strong>
                                        <span>Jakarta</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong>Format:</strong>
                                        <span>Hybrid</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong>Sertifikat:</strong>
                                        <span>Ya</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <strong>Uang Saku:</strong>
                                        <span>Ya</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
                
                <!-- Quota Information -->
                {{-- <div class="alert 
                    @if($latestPengajuan && $latestPengajuan->status === 'ditolak') alert-warning
                    @elseif($latestPengajuan && $latestPengajuan->status === 'disetujui') alert-success  
                    @elseif($latestPengajuan && $latestPengajuan->status === 'pending') alert-info
                    @else alert-info
                    @endif mt-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="mb-1">
                                <i class="bi bi-info-circle me-2"></i>
                                Status Pengajuan
                            </h6>
                            <p class="mb-0">
                                @if($latestPengajuan)
                                    @if($latestPengajuan->status === 'ditolak')
                                        Pengajuan terakhir <strong>ditolak</strong>. Anda dapat mengajukan ulang.
                                    @elseif($latestPengajuan->status === 'disetujui')
                                        Pengajuan Anda telah <strong>disetujui</strong>. Selamat!
                                    @elseif($latestPengajuan->status === 'pending')
                                        Pengajuan sedang <strong>diproses</strong>. Mohon tunggu.
                                    @endif
                                    <br>
                                @endif
                                Anda telah menggunakan <strong>{{ $totalPengajuan }}/5</strong> kuota pengajuan. 
                                @if($sisaKuota > 0)
                                    Tersisa <strong>{{ $sisaKuota }}x</strong> kesempatan.
                                @else
                                    <span class="text-danger">Kuota telah habis.</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4">
                            <div class="progress" style="height: 20px;">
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
                </div> --}}
                
                <div class="text-center mt-4">
                    @if($canCreatePengajuan)
                        <a href="{{ route('pengajuan.create') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i>
                            @if($latestPengajuan && $latestPengajuan->status === 'ditolak')
                                Daftar Ulang Program Magang
                            @else
                                Daftar Program Magang
                            @endif
                        </a>
                    @else
                        <button class="btn btn-secondary btn-lg" disabled title="{{ $cannotCreateReason }}">
                            <i class="bi bi-x-circle me-2"></i>
                            @if(strpos($cannotCreateReason, 'Kuota') !== false)
                                Kuota Pengajuan Habis
                            @elseif(strpos($cannotCreateReason, 'pending') !== false)
                                Sedang Diproses
                            @elseif(strpos($cannotCreateReason, 'disetujui') !== false)
                                Program Sudah Disetujui
                            @else
                                Tidak Dapat Mendaftar
                            @endif
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Requirements & Benefits -->
{{-- <div class="row">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-check-square me-2"></i>
                    Persyaratan
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-mortarboard text-primary me-3 mt-1"></i>
                            <div>
                                <strong>Mahasiswa Aktif</strong>
                                <p class="text-muted mb-0 small">Semester 4 ke atas dari berbagai jurusan</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-graph-up text-primary me-3 mt-1"></i>
                            <div>
                                <strong>IPK Minimal 3.0</strong>
                                <p class="text-muted mb-0 small">Menunjukkan kemampuan akademik yang baik</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-file-earmark-text text-primary me-3 mt-1"></i>
                            <div>
                                <strong>Dokumen Lengkap</strong>
                                <p class="text-muted mb-0 small">CV, surat pengantar dari kampus</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-heart text-primary me-3 mt-1"></i>
                            <div>
                                <strong>Motivasi Tinggi</strong>
                                <p class="text-muted mb-0 small">Semangat belajar dan berkontribusi</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-0">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-clock text-primary me-3 mt-1"></i>
                            <div>
                                <strong>Komitmen Waktu</strong>
                                <p class="text-muted mb-0 small">Dapat mengikuti program secara konsisten</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-gift me-2"></i>
                    Manfaat & Fasilitas
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-currency-dollar text-success me-3 mt-1"></i>
                            <div>
                                <strong>Uang Saku Bulanan</strong>
                                <p class="text-muted mb-0 small">Bantuan transportasi dan konsumsi</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-award text-success me-3 mt-1"></i>
                            <div>
                                <strong>Sertifikat Resmi</strong>
                                <p class="text-muted mb-0 small">Dari Kementerian Komunikasi dan Digital</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-people text-success me-3 mt-1"></i>
                            <div>
                                <strong>Mentoring Intensif</strong>
                                <p class="text-muted mb-0 small">Bimbingan dari praktisi berpengalaman</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-laptop text-success me-3 mt-1"></i>
                            <div>
                                <strong>Akses Fasilitas</strong>
                                <p class="text-muted mb-0 small">Lab komputer, WiFi, ruang kerja</p>
                            </div>
                        </div>
                    </li>
                    <li class="mb-0">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-briefcase text-success me-3 mt-1"></i>
                            <div>
                                <strong>Peluang Karir</strong>
                                <p class="text-muted mb-0 small">Networking dan rekomendasi kerja</p>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div> --}}

<!-- Timeline Process -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-list-ol me-2"></i>
                    Alur Pendaftaran
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <strong>1</strong>
                        </div>
                        <h6>Daftar Online</h6>
                        <p class="text-muted small">Lengkapi formulir pendaftaran dan upload dokumen</p>
                    </div>
                    <div class="col-md-4 text-center mb-4">
                        <div class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <strong>2</strong>
                        </div>
                        <h6>Review Dokumen</h6>
                        <p class="text-muted small">Tim akan meninjau aplikasi Anda dalam 1-3 hari kerja</p>
                    </div>
                    {{-- <div class="col-md-3 text-center mb-4">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <strong>3</strong>
                        </div>
                        <h6>Wawancara</h6>
                        <p class="text-muted small">Interview online atau offline (jika lolos seleksi berkas)</p>
                    </div> --}}
                    <div class="col-md-4 text-center mb-4">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <strong>3</strong>
                        </div>
                        <h6>Mulai Magang</h6>
                        <p class="text-muted small">Orientasi dan penempatan sesuai minat & kemampuan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.bg-gradient {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
}

.card:hover {
    transform: translateY(-2px);
    transition: transform 0.2s ease-in-out;
}
</style>
@endpush 