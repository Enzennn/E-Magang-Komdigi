@extends('layouts.app')

@section('title', 'Ajukan Magang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-0">
                    <i class="bi bi-plus-circle me-2"></i>
                    Formulir Pengajuan Magang
                </h2>
                <p class="text-muted mb-0">Lengkapi formulir berikut untuk mengajukan magang di KOMDIGI</p>
            </div>
            <div>
                <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Progress Steps -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-6">
                        <div class="step-item active">
                            <div class="step-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <h6 class="mt-2">Data Pribadi</h6>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="step-item">
                            <div class="step-icon">
                                <i class="bi bi-cloud-upload-fill"></i>
                            </div>
                            <h6 class="mt-2">Upload Dokumen</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form -->
<form action="{{ route('pengajuan.store') }}" method="POST" enctype="multipart/form-data" id="pengajuanForm">
    @csrf
    
    <!-- Step 1: Data Pribadi -->
    <div class="step-content" id="step1">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person me-2"></i>
                    Step 1: Data Pribadi
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <h6><i class="bi bi-info-circle me-2"></i>Program Magang KOMDIGI</h6>
                    <p class="mb-0">Anda akan mendaftar untuk Program Magang Kementerian Komunikasi dan Digital</p>
                </div>
                
                <!-- Quota Warning -->
                {{-- <div class="alert alert-warning mb-4">
                    <h6><i class="bi bi-exclamation-triangle me-2"></i>Informasi Kuota Pengajuan</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Total Pengajuan:</strong> {{ $totalPengajuan }}/5</p>
                            <p class="mb-0"><strong>Sisa Kuota:</strong> {{ $sisaKuota }}x</p>
                        </div>
                        <div class="col-md-6">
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
                    @if($sisaKuota == 1)
                        <hr>
                        <p class="mb-0 text-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Peringatan:</strong> Ini adalah pengajuan terakhir Anda! Pastikan data sudah benar.
                        </p>
                    @endif
                </div> --}}
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                   id="nama_lengkap" name="nama_lengkap" value="{{ Auth::user()->name }}" required readonly>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email_aktif" class="form-label">Email Aktif <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email_aktif') is-invalid @enderror" 
                                   id="email_aktif" name="email_aktif" value="{{ Auth::user()->email }}" required readonly>
                            @error('email_aktif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                   id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                   id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="alamat_lengkap" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('alamat_lengkap') is-invalid @enderror" 
                              id="alamat_lengkap" name="alamat_lengkap" rows="3" required>{{ old('alamat_lengkap') }}</textarea>
                    @error('alamat_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nomor_telepon" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('nomor_telepon') is-invalid @enderror" 
                                   id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required>
                            @error('nomor_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nomor_identitas" class="form-label">Nomor Identitas (KTP/SIM/Passport) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nomor_identitas') is-invalid @enderror" 
                                   id="nomor_identitas" name="nomor_identitas" value="{{ old('nomor_identitas') }}" required>
                            @error('nomor_identitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Step 2: Upload Dokumen -->
    <div class="step-content d-none" id="step2">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-cloud-upload me-2"></i>
                    Step 2: Upload Dokumen
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="file_cv" class="form-label">Upload CV <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('file_cv') is-invalid @enderror" 
                                   id="file_cv" name="file_cv" accept=".pdf,.doc,.docx" required>
                            <div class="form-text">
                                Format: PDF, DOC, DOCX. Maksimal 5MB.
                            </div>
                            @error('file_cv')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="file_surat_pengantar" class="form-label">Upload Surat Pengantar <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('file_surat_pengantar') is-invalid @enderror" 
                                   id="file_surat_pengantar" name="file_surat_pengantar" accept=".pdf" required>
                            <div class="form-text">
                                Format: PDF. Maksimal 2MB.
                            </div>
                            @error('file_surat_pengantar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="bi bi-info-circle me-2"></i>Persyaratan Dokumen:</h6>
                    <ul class="mb-0">
                        <li><strong>CV:</strong> Curriculum Vitae terbaru dengan informasi lengkap tentang pendidikan, pengalaman, dan keahlian.</li>
                        <li><strong>Surat Pengantar:</strong> Surat pengantar resmi dari institusi pendidikan yang menyatakan bahwa Anda adalah mahasiswa aktif atau surat keterangan lainnya.</li>
                    </ul>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="agreement" required>
                    <label class="form-check-label" for="agreement">
                        Saya menyatakan bahwa data yang saya berikan adalah benar dan dapat dipertanggungjawabkan. 
                        Saya bersedia mengikuti seluruh ketentuan program magang KOMDIGI.
                    </label>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation Buttons -->
    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" id="prevBtn" onclick="changeStep(-1)" style="display: none;">
                    <i class="bi bi-arrow-left me-2"></i>
                    Sebelumnya
                </button>
                <div></div>
                <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">
                    Selanjutnya
                    <i class="bi bi-arrow-right ms-2"></i>
                </button>
                <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                    <i class="bi bi-send me-2"></i>
                    Kirim Pengajuan
                </button>
            </div>
        </div>
    </div>
</form>

@endsection

@push('styles')
<style>
.step-item {
    position: relative;
}

.step-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background-color: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 1.5rem;
    color: #6c757d;
    transition: all 0.3s ease;
}

.step-item.active .step-icon {
    background-color: var(--primary-color);
    color: white;
}

.step-item.completed .step-icon {
    background-color: var(--success-color);
    color: white;
}

.step-item h6 {
    margin-top: 10px;
    color: #6c757d;
    font-size: 0.9rem;
}

.step-item.active h6 {
    color: var(--primary-color);
    font-weight: 600;
}

.step-item.completed h6 {
    color: var(--success-color);
    font-weight: 600;
}

@media (max-width: 768px) {
    .step-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .step-item h6 {
        font-size: 0.8rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
let currentStep = 1;
const totalSteps = 2;

function showStep(step) {
    console.log('showStep called with step:', step, 'totalSteps:', totalSteps);
    
    // Hide all steps
    for (let i = 1; i <= totalSteps; i++) {
        const stepElement = document.getElementById('step' + i);
        if (stepElement) {
            stepElement.classList.add('d-none');
        }
        const stepIndicator = document.querySelector(`.step-item:nth-child(${i})`);
        if (stepIndicator) {
            stepIndicator.classList.remove('active', 'completed');
        }
    }
    
    // Show current step
    const currentStepElement = document.getElementById('step' + step);
    if (currentStepElement) {
        currentStepElement.classList.remove('d-none');
    }
    
    // Update step indicators
    for (let i = 1; i <= step; i++) {
        const stepIndicator = document.querySelector(`.step-item:nth-child(${i})`);
        if (stepIndicator) {
            if (i < step) {
                stepIndicator.classList.add('completed');
            } else if (i === step) {
                stepIndicator.classList.add('active');
            }
        }
    }
    
    // Update navigation buttons
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn'); 
    const submitBtn = document.getElementById('submitBtn');
    
    console.log('Button elements:', {prevBtn, nextBtn, submitBtn});
    console.log('Current step:', step, 'Is last step:', step === totalSteps);
    
    if (prevBtn) {
        prevBtn.style.display = step === 1 ? 'none' : 'inline-block';
    }
    
    if (nextBtn) {
        nextBtn.style.display = step === totalSteps ? 'none' : 'inline-block';
    }
    
    if (submitBtn) {
        submitBtn.style.display = step === totalSteps ? 'inline-block' : 'none';
    }
    
    console.log('Button visibility after update:', {
        prevBtnDisplay: prevBtn?.style.display,
        nextBtnDisplay: nextBtn?.style.display, 
        submitBtnDisplay: submitBtn?.style.display
    });
}

function changeStep(direction) {
    console.log('changeStep called with direction:', direction);
    console.log('Current step before change:', currentStep);
    
    if (direction === 1 && currentStep < totalSteps) {
        if (validateStep(currentStep)) {
            currentStep++;
            console.log('Moving to step:', currentStep);
            showStep(currentStep);
        }
    } else if (direction === -1 && currentStep > 1) {
        currentStep--;
        console.log('Moving back to step:', currentStep);
        showStep(currentStep);
    } else {
        console.log('Cannot change step. Direction:', direction, 'Current:', currentStep, 'Total:', totalSteps);
    }
}

function validateStep(step) {
    const stepElement = document.getElementById('step' + step);
    if (!stepElement) return false;
    
    const requiredFields = stepElement.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (field.type === 'checkbox') {
            if (!field.checked) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        } else if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        alert('Mohon lengkapi semua field yang wajib diisi.');
    }
    
    return isValid;
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    // Initialize step display
    showStep(1);
    
    // Debug: Log button elements after DOM is ready
    setTimeout(() => {
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn'); 
        const submitBtn = document.getElementById('submitBtn');
        console.log('After timeout - Button elements:', {prevBtn, nextBtn, submitBtn});
    }, 100);
});
</script>
@endpush 