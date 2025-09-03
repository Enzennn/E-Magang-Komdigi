@extends('layouts.admin')

@section('title', 'Detail Pengajuan')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Detail Pengajuan</h1>
            <p class="text-muted">{{ $pengajuan->nomor_pengajuan }}</p>
        </div>
        <div>
            <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Pengajuan -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-person me-2"></i>Informasi Pelamar
                    </h6>
                    <div>
                        @if($pengajuan->status === 'pending')
                            <span class="badge bg-warning">Menunggu Review</span>
                        @elseif($pengajuan->status === 'disetujui')
                            <span class="badge bg-success">Disetujui</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Nama Lengkap:</td>
                                    <td>{{ $pengajuan->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tempat, Tanggal Lahir:</td>
                                    <td>{{ $pengajuan->tempat_lahir }}, {{ $pengajuan->tanggal_lahir->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Umur:</td>
                                    <td>{{ $pengajuan->umur }} tahun</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nomor Identitas:</td>
                                    <td>{{ $pengajuan->nomor_identitas }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">Email Aktif:</td>
                                    <td>{{ $pengajuan->email_aktif }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nomor Telepon:</td>
                                    <td>{{ $pengajuan->nomor_telepon }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Pengajuan:</td>
                                    <td>{{ $pengajuan->created_at->format('d F Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">User Account:</td>
                                    <td>{{ $pengajuan->user->name }} ({{ $pengajuan->user->email }})</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="fw-bold">Alamat Lengkap:</h6>
                            <p class="text-muted">{{ $pengajuan->alamat_lengkap }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-file-earmark me-2"></i>Dokumen Pendukung
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-pdf text-danger" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Curriculum Vitae (CV)</h6>
                                    @if($pengajuan->file_cv)
                                        <a href="{{ route('admin.pengajuan.download', [$pengajuan->id, 'cv']) }}" 
                                           class="btn btn-primary btn-sm">
                                            <i class="bi bi-download me-1"></i>Download CV
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada file</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body text-center">
                                    <i class="bi bi-file-text text-info" style="font-size: 3rem;"></i>
                                    <h6 class="mt-2">Surat Pengantar</h6>
                                    @if($pengajuan->file_surat_pengantar)
                                        <a href="{{ route('admin.pengajuan.download', [$pengajuan->id, 'surat']) }}" 
                                           class="btn btn-secondary btn-sm">
                                            <i class="bi bi-download me-1"></i>Download Surat
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak ada file</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Panel -->
        <div class="col-lg-4 mb-4">
            <!-- Status & Action -->
            <div class="card">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-gear me-2"></i>Status & Aksi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Saat Ini:</label>
                        <div>
                            @if($pengajuan->status === 'pending')
                                <span class="badge bg-warning fs-6">Menunggu Review</span>
                            @elseif($pengajuan->status === 'disetujui')
                                <span class="badge bg-success fs-6">Disetujui</span>
                            @else
                                <span class="badge bg-danger fs-6">Ditolak</span>
                            @endif
                        </div>
                    </div>

                    @if($pengajuan->status === 'pending')
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" 
                                    data-bs-toggle="modal" data-bs-target="#approveModal">
                                <i class="bi bi-check me-1"></i>Setujui Pengajuan
                            </button>
                            <button type="button" class="btn btn-danger" 
                                    data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bi bi-x me-1"></i>Tolak Pengajuan
                            </button>
                        </div>
                    @endif

                    @if($pengajuan->catatan_admin)
                        <div class="mt-4">
                            <label class="form-label fw-bold">Catatan Admin:</label>
                            <div class="p-3 bg-light rounded">
                                {{ $pengajuan->catatan_admin }}
                            </div>
                        </div>
                    @endif

                    @if($pengajuan->admin)
                        <div class="mt-3">
                            <label class="form-label fw-bold">Diproses oleh:</label>
                            <div>{{ $pengajuan->admin->name }}</div>
                            <small class="text-muted">
                                @if($pengajuan->tanggal_disetujui)
                                    {{ $pengajuan->tanggal_disetujui->format('d F Y, H:i') }}
                                @elseif($pengajuan->tanggal_ditolak)
                                    {{ $pengajuan->tanggal_ditolak->format('d F Y, H:i') }}
                                @endif
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">
                        <i class="bi bi-info-circle me-2"></i>Informasi Tambahan
                    </h6>
                </div>
                <div class="card-body">
                    <small class="text-muted">
                        <strong>Dibuat:</strong> {{ $pengajuan->created_at->format('d F Y, H:i') }}
                        <br>
                        <strong>Diupdate:</strong> {{ $pengajuan->updated_at->format('d F Y, H:i') }}
                        <br>
                        <strong>ID Pengajuan:</strong> {{ $pengajuan->id }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

@if($pengajuan->status === 'pending')
<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui Pengajuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.pengajuan.approve', $pengajuan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui pengajuan dari <strong>{{ $pengajuan->nama_lengkap }}</strong>?</p>
                    <div class="mb-3">
                        <label for="catatan_admin" class="form-label">Catatan Admin (Opsional)</label>
                        <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="3" 
                                  placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check me-1"></i>Setujui
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Pengajuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.pengajuan.reject', $pengajuan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak pengajuan dari <strong>{{ $pengajuan->nama_lengkap }}</strong>?</p>
                    <div class="mb-3">
                        <label for="catatan_admin" class="form-label">Catatan Admin <span class="text-danger">*</span></label>
                        <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="3" 
                                  placeholder="Jelaskan alasan penolakan..." required></textarea>
                        <small class="text-muted">Catatan wajib diisi untuk penolakan</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x me-1"></i>Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection 