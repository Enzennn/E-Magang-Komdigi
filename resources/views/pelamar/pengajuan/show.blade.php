@extends('layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0">
                    <i class="bi bi-eye me-2"></i>
                    Detail Pengajuan Magang
                </h2>
                <p class="text-muted mb-0">{{ $pengajuan->nomor_pengajuan }}</p>
            </div>
            <div>
                <a href="{{ route('pengajuan.riwayat') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Status Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Status Pengajuan</h5>
                        <span class="badge bg-{{ $pengajuan->status_color }} fs-6">
                            {{ $pengajuan->status_label }}
                        </span>
                    </div>
                    <div class="text-end">
                        <small class="text-muted d-block">Diajukan pada:</small>
                        <strong>{{ $pengajuan->created_at->format('d F Y, H:i') }}</strong>
                    </div>
                </div>
                
                @if($pengajuan->catatan_admin)
                <hr>
                <div class="alert alert-info">
                    <h6><i class="bi bi-chat-left-text me-2"></i>Catatan Admin:</h6>
                    <p class="mb-0">{{ $pengajuan->catatan_admin }}</p>
                </div>
                @endif
                
                @if($pengajuan->tanggal_disetujui)
                <hr>
                <div class="text-success">
                    <i class="bi bi-check-circle me-2"></i>
                    <strong>Disetujui pada: {{ $pengajuan->tanggal_disetujui->format('d F Y, H:i') }}</strong>
                </div>
                @elseif($pengajuan->tanggal_ditolak)
                <hr>
                <div class="text-danger">
                    <i class="bi bi-x-circle me-2"></i>
                    <strong>Ditolak pada: {{ $pengajuan->tanggal_ditolak->format('d F Y, H:i') }}</strong>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Data Pribadi -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person me-2"></i>
                    Data Pribadi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Nama Lengkap</label>
                            <p class="mb-0 fw-semibold">{{ $pengajuan->nama_lengkap }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Email Aktif</label>
                            <p class="mb-0">{{ $pengajuan->email_aktif }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Tempat, Tanggal Lahir</label>
                            <p class="mb-0">{{ $pengajuan->tempat_lahir }}, {{ $pengajuan->tanggal_lahir->format('d F Y') }}</p>
                            <small class="text-muted">(Usia: {{ $pengajuan->umur }} tahun)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Nomor Telepon</label>
                            <p class="mb-0">{{ $pengajuan->nomor_telepon }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted">Nomor Identitas</label>
                            <p class="mb-0">{{ $pengajuan->nomor_identitas }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-muted">Alamat Lengkap</label>
                    <p class="mb-0">{{ $pengajuan->alamat_lengkap }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Dokumen -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark me-2"></i>
                    Dokumen
                </h5>
            </div>
            <div class="card-body">
                @if($pengajuan->hasCV())
                <div class="d-flex align-items-center justify-content-between mb-3 p-3 border rounded">
                    <div>
                        <h6 class="mb-1">
                            <i class="bi bi-file-person text-primary me-2"></i>
                            Curriculum Vitae
                        </h6>
                        <small class="text-muted">Dokumen CV</small>
                    </div>
                    <a href="{{ route('pengajuan.download', [$pengajuan->id, 'cv']) }}" 
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
                @endif
                
                @if($pengajuan->hasSuratPengantar())
                <div class="d-flex align-items-center justify-content-between mb-3 p-3 border rounded">
                    <div>
                        <h6 class="mb-1">
                            <i class="bi bi-file-pdf text-danger me-2"></i>
                            Surat Pengantar
                        </h6>
                        <small class="text-muted">Dokumen surat pengantar</small>
                    </div>
                    <a href="{{ route('pengajuan.download', [$pengajuan->id, 'surat']) }}" 
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download"></i>
                    </a>
                </div>
                @endif
                
                @if(!$pengajuan->isCompleteDocuments())
                <div class="alert alert-warning">
                    <small>
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Beberapa dokumen belum tersedia
                    </small>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Program Info -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Program Magang
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Program:</strong> Magang KOMDIGI</p>
                <p class="mb-2"><strong>Institusi:</strong> Kementerian Komunikasi dan Digital</p>
                <p class="mb-0"><strong>Jenis:</strong> Program Magang Umum</p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.fs-6 {
    font-size: 1rem !important;
}

.form-label {
    font-weight: 600;
    font-size: 0.875rem;
}

.border {
    border-color: #dee2e6 !important;
}
</style>
@endpush 