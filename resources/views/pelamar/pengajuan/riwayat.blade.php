@extends('layouts.app')

@section('title', 'Riwayat Pengajuan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Pengajuan Magang
                </h2>
                <p class="text-muted mb-0">Pantau status dan progress pengajuan magang Anda</p>
                {{-- <small class="text-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Kuota pengajuan: {{ $totalPengajuan }}/5 terpakai
                    @if($sisaKuota > 0)
                        ({{ $sisaKuota }} tersisa)
                    @else
                        (kuota habis)
                    @endif
                    @if($latestPengajuan)
                        | Status terakhir: 
                        <span class="badge bg-{{ 
                            $latestPengajuan->status === 'pending' ? 'warning' : 
                            ($latestPengajuan->status === 'disetujui' ? 'success' : 'danger') 
                        }} ms-1">{{ ucfirst($latestPengajuan->status) }}</span>
                    @endif
                </small> --}}
            </div>
            <div>
                <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-primary me-2">
                    <i class="bi bi-info-circle me-2"></i>
                    Info Program
                </a>
                @if($canCreatePengajuan)
                    <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>
                        @if($latestPengajuan && $latestPengajuan->status === 'ditolak')
                            Ajukan Ulang
                            <span class="badge bg-warning text-dark ms-1">Coba Lagi</span>
                        @else
                            Ajukan Magang Baru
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
                            Tidak Tersedia
                        @endif
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

@if($pengajuanList->count() > 0)
    <!-- Pengajuan List -->
    <div class="row">
        @foreach($pengajuanList as $pengajuan)
        <div class="col-lg-6 col-xl-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="bi bi-file-person me-2"></i>
                        Program Magang KOMDIGI
                    </h6>
                    <span class="badge bg-{{ $pengajuan->status_color }}">
                        {{ $pengajuan->status_label }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">
                            <i class="bi bi-hash me-1"></i>
                            No. Pengajuan: {{ $pengajuan->nomor_pengajuan }}
                        </small>
                        <small class="text-muted d-block">
                            <i class="bi bi-calendar me-1"></i>
                            Diajukan: {{ $pengajuan->created_at->format('d M Y H:i') }}
                        </small>
                        <small class="text-muted d-block">
                            <i class="bi bi-person me-1"></i>
                            Nama: {{ $pengajuan->nama_lengkap }}
                        </small>
                    </div>
                    
                    @if($pengajuan->catatan_admin)
                    <div class="alert alert-info alert-sm p-2 mb-3">
                        <small>
                            <i class="bi bi-chat-left-text me-1"></i>
                            <strong>Catatan Admin:</strong><br>
                            {{ $pengajuan->catatan_admin }}
                        </small>
                    </div>
                    @endif
                    
                    <div class="progress mb-2" style="height: 8px;">
                        @php
                            $progress = match($pengajuan->status) {
                                'pending' => 33,
                                'disetujui' => 100,
                                'ditolak' => 100,
                                default => 0
                            };
                        @endphp
                        <div class="progress-bar bg-{{ $pengajuan->status_color }}" 
                             style="width: {{ $progress }}%"></div>
                    </div>
                    <small class="text-muted">
                        Status: {{ $pengajuan->status_label }}
                        @if($pengajuan->tanggal_disetujui)
                            (Disetujui: {{ $pengajuan->tanggal_disetujui->format('d M Y') }})
                        @elseif($pengajuan->tanggal_ditolak)
                            (Ditolak: {{ $pengajuan->tanggal_ditolak->format('d M Y') }})
                        @endif
                    </small>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex gap-2">
                        <a href="{{ route('pengajuan.show', $pengajuan->id) }}" 
                           class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="bi bi-eye me-1"></i>
                            Detail
                        </a>
                        
                        {{-- @if($pengajuan->hasCV())
                        <a href="{{ route('pengajuan.download', [$pengajuan->id, 'cv']) }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-download"></i>
                        </a>
                        @endif
                        
                        @if($pengajuan->hasSuratPengantar())
                        <a href="{{ route('pengajuan.download', [$pengajuan->id, 'surat']) }}" 
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                        @endif --}}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                {{ $pengajuanList->links() }}
            </div>
        </div>
    </div>
@else
    <!-- Empty State -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mt-3">Belum Ada Pengajuan</h4>
                    <p class="text-muted mb-4">
                        Anda belum pernah mengajukan magang. Mulai dengan mengajukan magang pertama Anda!
                    </p>
                    <div class="mb-3">
                        {{-- <span class="badge bg-info fs-6">Kuota: {{ $sisaKuota }}/5 tersisa</span> --}}
                    </div>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-info-circle me-2"></i>
                            Lihat Program Magang
                        </a>
                        @if($canCreatePengajuan)
                            <a href="{{ route('pengajuan.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i>
                                Ajukan Magang Sekarang
                            </a>
                        @else
                            <button class="btn btn-secondary" disabled title="{{ $cannotCreateReason }}">
                                <i class="bi bi-x-circle me-2"></i>
                                @if(strpos($cannotCreateReason, 'Kuota') !== false)
                                    Kuota Habis
                                @else
                                    Tidak Dapat Mengajukan
                                @endif
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Status Legend -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Keterangan Status
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-warning me-3">Menunggu Review</span>
                            <small>Pengajuan sedang menunggu untuk ditinjau oleh admin</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-success me-3">Disetujui</span>
                            <small>Pengajuan telah disetujui dan dapat memulai program magang (tidak dapat mengajukan lagi)</small>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <span class="badge bg-danger me-3">Ditolak</span>
                            <small>Pengajuan tidak dapat disetujui (dapat mengajukan ulang)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.alert-sm {
    font-size: 0.8rem;
}

.card:hover {
    transform: translateY(-2px);
    transition: transform 0.2s ease-in-out;
}

.progress {
    background-color: #e9ecef;
}

.badge {
    font-size: 0.75rem;
}
</style>
@endpush 