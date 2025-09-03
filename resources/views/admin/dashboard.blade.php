@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
        <div class="text-muted">
            <i class="bi bi-calendar me-1"></i>
            {{ now()->isoFormat('dddd, D MMMM YYYY') }}
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Total Pengajuan
                            </div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['total_pengajuan'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-file-earmark-text fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Menunggu Review
                            </div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['pending'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card bg-success text-white h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Disetujui
                            </div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['disetujui'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Ditolak
                            </div>
                            <div class="h5 mb-0 font-weight-bold">{{ $stats['ditolak'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-x-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pengajuan Pending -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-clock me-2"></i>Pengajuan Menunggu Review
                    </h6>
                    <a href="{{ route('admin.pengajuan.index', ['status' => 'pending']) }}" class="btn btn-sm btn-light">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @if($pengajuanPending->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No. Pengajuan</th>
                                        <th>Nama Pelamar</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>  
                                </thead>
                                <tbody>
                                    @foreach($pengajuanPending as $pengajuan)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">{{ $pengajuan->nomor_pengajuan }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $pengajuan->nama_lengkap }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $pengajuan->user->email }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <small>{{ $pengajuan->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> Review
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
                            <p class="text-muted mt-2">Tidak ada pengajuan yang menunggu review</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pengajuan Terbaru -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru
                    </h6>
                </div>
                <div class="card-body">
                    @if($pengajuanTerbaru->count() > 0)
                        @foreach($pengajuanTerbaru as $pengajuan)
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                @if($pengajuan->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($pengajuan->status === 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $pengajuan->nama_lengkap }}</div>
                                <small class="text-muted">{{ $pengajuan->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-3">
                            <i class="bi bi-inbox text-muted" style="font-size: 2rem;"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada aktivitas</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Chart untuk statistik (bisa ditambahkan nanti)
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Dashboard loaded');
    });
</script>
@endpush 