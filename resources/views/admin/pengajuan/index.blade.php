@extends('layouts.admin')

@section('title', 'Kelola Pengajuan')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Kelola Pengajuan Magang</h1>
            <p class="text-muted">Kelola semua pengajuan magang yang masuk</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold">
                <i class="bi bi-funnel me-2"></i>Filter Pengajuan
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pengajuan.index') }}" id="filterForm">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" {{ $request->status == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="tanggal_dari" class="form-label">Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" id="tanggal_dari" class="form-control" 
                               value="{{ $request->tanggal_dari }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="tanggal_sampai" class="form-label">Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" id="tanggal_sampai" class="form-control" 
                               value="{{ $request->tanggal_sampai }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="search" class="form-label">Pencarian</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               placeholder="Nama, email, atau nomor pengajuan..." 
                               value="{{ $request->search }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i>Reset
                        </a>
                        @if($request->anyFilled(['status', 'tanggal_dari', 'tanggal_sampai', 'search']) && $request->status != 'semua')
                            <span class="ms-3 text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Menampilkan {{ $pengajuanList->total() }} hasil
                            </span>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Pengajuan Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">
                <i class="bi bi-list-ul me-2"></i>Daftar Pengajuan ({{ $pengajuanList->total() }})
            </h6>
        </div>
        <div class="card-body">
            @if($pengajuanList->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Pengajuan</th>
                                <th>Pelamar</th>
                                <th>Kontak</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Dokumen</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengajuanList as $pengajuan)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $pengajuan->nomor_pengajuan }}</span>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $pengajuan->nama_lengkap }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $pengajuan->user->name }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <i class="bi bi-envelope me-1"></i>{{ $pengajuan->email_aktif }}
                                        <br>
                                        <i class="bi bi-telephone me-1"></i>{{ $pengajuan->nomor_telepon }}
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        {{ $pengajuan->created_at->format('d/m/Y') }}
                                        <br>
                                        <small class="text-muted">{{ $pengajuan->created_at->diffForHumans() }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($pengajuan->status === 'pending')
                                        <span class="badge bg-warning">Menunggu Review</span>
                                    @elseif($pengajuan->status === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if($pengajuan->file_cv)
                                            <a href="{{ route('admin.pengajuan.download', [$pengajuan->id, 'cv']) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Download CV">
                                                <i class="bi bi-file-pdf"></i>
                                            </a>
                                        @endif
                                        @if($pengajuan->file_surat_pengantar)
                                            <a href="{{ route('admin.pengajuan.download', [$pengajuan->id, 'surat']) }}" 
                                               class="btn btn-sm btn-outline-secondary" title="Download Surat">
                                                <i class="bi bi-file-text"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" 
                                           class="btn btn-sm btn-primary" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($pengajuan->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#approveModal{{ $pengajuan->id }}"
                                                    title="Setujui">
                                                <i class="bi bi-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#rejectModal{{ $pengajuan->id }}"
                                                    title="Tolak">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @if($pengajuan->status === 'pending')
                            <!-- Approve Modal -->
                            <div class="modal fade" id="approveModal{{ $pengajuan->id }}" tabindex="-1">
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
                            <div class="modal fade" id="rejectModal{{ $pengajuan->id }}" tabindex="-1">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Menampilkan {{ $pengajuanList->firstItem() }} - {{ $pengajuanList->lastItem() }} 
                        dari {{ $pengajuanList->total() }} hasil
                    </div>
                    <div>
                        {{ $pengajuanList->appends($request->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 text-muted">Tidak ada pengajuan ditemukan</h5>
                    <p class="text-muted">Tidak ada pengajuan yang sesuai dengan filter yang dipilih.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto submit form when select changes (for better UX)
        document.getElementById('status').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
</script>
@endpush 