<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar - Kementerian Komunikasi dan Digital</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #006db0;
            --secondary-color: #edbb1a;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .auth-container {
            width: 100%;
            max-width: 1200px;
            padding: 1rem;
        }
        
        .auth-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            width: 100%;
            margin: 0 auto;
        }
        
        .auth-left {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            min-height: 100%;
            height: 100%;
        }
        
        .auth-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .auth-right {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .row.g-0 {
            min-height: auto;
        }
        
        .col-lg-5 {
            display: flex;
            flex-direction: column;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.75rem 1.5rem;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background-color: #005a94;
            border-color: #005a94;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 109, 176, 0.25);
        }
        
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        .logo {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .step.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .step.completed {
            background-color: #28a745;
            color: white;
        }
        
        @media (max-width: 768px) {
            .auth-left {
                padding: 2rem;
                text-align: center;
            }
            
            .auth-right {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="auth-card">
                        <div class="row g-0">
                            <!-- Left Side - Branding -->
                            <div class="col-lg-5 d-none d-lg-block">
                                <div class="auth-left">
                                    <div class="position-relative">
                                        <div class="logo">
                                            <img src="{{ asset('image/logo.png') }}" alt="KOMDIGI Logo" height="32" class="me-2" style="background-color: white; padding: 4px; border-radius: 4px;">
                                            KOMDIGI
                                        </div>
                                        <h3 class="mb-4">Bergabung dengan Kami</h3>
                                        <p class="mb-4 opacity-90">
                                            Daftarkan diri Anda untuk mengikuti program magang di Kementerian 
                                            Komunikasi dan Digital
                                        </p>
                                        
                                        {{-- <div class="mt-5">
                                            <h5 class="mb-3">Mengapa Memilih KOMDIGI?</h5>
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="bi bi-check-circle-fill me-3" style="font-size: 1.2rem;"></i>
                                                <span>Program magang terstruktur dan terarah</span>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="bi bi-check-circle-fill me-3" style="font-size: 1.2rem;"></i>
                                                <span>Mentor berpengalaman dari industri</span>
                                            </div>
                                            <div class="d-flex align-items-center mb-3">
                                                <i class="bi bi-check-circle-fill me-3" style="font-size: 1.2rem;"></i>
                                                <span>Sertifikat resmi dari pemerintah</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-check-circle-fill me-3" style="font-size: 1.2rem;"></i>
                                                <span>Peluang karir di sektor digital</span>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Side - Registration Form -->
                            <div class="col-lg-7">
                                <div class="auth-right">
                                    <div class="text-center mb-4 d-lg-none">
                                        <h3 class="text-primary">
                                            <img src="{{ asset('image/logo.png') }}" alt="KOMDIGI Logo" height="32" class="me-2" style="background-color: white; padding: 4px; border-radius: 4px;">
                                            KOMDIGI
                                        </h3>
                                    </div>
                                    
                                    <h4 class="mb-1">Buat Akun Baru</h4>
                                    <p class="text-muted mb-4">Lengkapi informasi di bawah untuk mendaftar</p>

                                    <!-- Flash Messages -->
                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="bi bi-check-circle me-2"></i>
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    @if(session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="bi bi-exclamation-triangle me-2"></i>
                                            {{ session('error') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('register') }}">
                                        @csrf
                                        
                                        <!-- Hidden role field -->
                                        <input type="hidden" name="role" value="pelamar">
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-person"></i>
                                                        </span>
                                                        <input type="text" 
                                                               class="form-control @error('name') is-invalid @enderror" 
                                                               id="name" 
                                                               name="name" 
                                                               value="{{ old('name') }}" 
                                                               placeholder="Nama lengkap Anda"
                                                               required>
                                                    </div>
                                                    @error('name')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-envelope"></i>
                                                        </span>
                                                        <input type="email" 
                                                               class="form-control @error('email') is-invalid @enderror" 
                                                               id="email" 
                                                               name="email" 
                                                               value="{{ old('email') }}" 
                                                               placeholder="email@example.com"
                                                               required>
                                                    </div>
                                                    @error('email')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-lock"></i>
                                                        </span>
                                                        <input type="password" 
                                                               class="form-control @error('password') is-invalid @enderror" 
                                                               id="password" 
                                                               name="password" 
                                                               placeholder="Minimal 8 karakter"
                                                               required>
                                                        <button class="btn btn-outline-secondary" 
                                                                type="button" 
                                                                id="togglePassword">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                    </div>
                                                    @error('password')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-lock-fill"></i>
                                                        </span>
                                                        <input type="password" 
                                                               class="form-control" 
                                                               id="password_confirmation" 
                                                               name="password_confirmation" 
                                                               placeholder="Ulangi password"
                                                               required>
                                                        <button class="btn btn-outline-secondary" 
                                                                type="button" 
                                                                id="togglePasswordConfirm">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-telephone"></i>
                                                        </span>
                                                        <input type="tel" 
                                                               class="form-control @error('phone') is-invalid @enderror" 
                                                               id="phone" 
                                                               name="phone" 
                                                               value="{{ old('phone') }}" 
                                                               placeholder="08xxxxxxxxxx"
                                                               required>
                                                    </div>
                                                    @error('phone')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="date_of_birth" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-calendar"></i>
                                                        </span>
                                                        <input type="date" 
                                                               class="form-control @error('date_of_birth') is-invalid @enderror" 
                                                               id="date_of_birth" 
                                                               name="date_of_birth" 
                                                               value="{{ old('date_of_birth') }}" 
                                                               required>
                                                    </div>
                                                    @error('date_of_birth')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="nim_nip" class="form-label">NIM/NIP <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-card-text"></i>
                                                        </span>
                                                        <input type="text" 
                                                               class="form-control @error('nim_nip') is-invalid @enderror" 
                                                               id="nim_nip" 
                                                               name="nim_nip" 
                                                               value="{{ old('nim_nip') }}" 
                                                               placeholder="Masukkan NIM/NIP"
                                                               required>
                                                    </div>
                                                    @error('nim_nip')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="program_studi" class="form-label">Program Studi <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="bi bi-mortarboard"></i>
                                                        </span>
                                                        <input type="text" 
                                                               class="form-control @error('program_studi') is-invalid @enderror" 
                                                               id="program_studi" 
                                                               name="program_studi" 
                                                               value="{{ old('program_studi') }}" 
                                                               placeholder="Masukkan Program Studi"
                                                               required>
                                                    </div>
                                                    @error('program_studi')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        {{-- <div class="mb-3">
                                            <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="bi bi-geo-alt"></i>
                                                </span>
                                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                                          id="address" 
                                                          name="address" 
                                                          rows="3" 
                                                          placeholder="Alamat lengkap tempat tinggal"
                                                          required>{{ old('address') }}</textarea>
                                            </div>
                                            @error('address')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div> --}}

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       id="terms" 
                                                       required>
                                                <label class="form-check-label" for="terms">
                                                    Saya menyetujui <a href="#" class="text-primary">Syarat dan Ketentuan</a> 
                                                    serta <a href="#" class="text-primary">Kebijakan Privasi</a> yang berlaku.
                                                </label>
                                            </div>
                                        </div>

                                        <div class="d-grid mb-3">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="bi bi-person-plus me-2"></i>
                                                Daftar Sekarang
                                            </button>
                                        </div>
                                    </form>

                                    <div class="text-center">
                                        <p class="mb-0">
                                            Sudah punya akun? 
                                            <a href="{{ route('login') }}" 
                                               class="text-primary text-decoration-none fw-semibold">
                                                Masuk di sini
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Toggle password confirmation visibility
        document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
            const passwordConfirm = document.getElementById('password_confirmation');
            const icon = this.querySelector('i');
            
            if (passwordConfirm.type === 'password') {
                passwordConfirm.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordConfirm.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert && alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });
        });

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthText = document.getElementById('passwordStrength');
            
            if (password.length < 8) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });

        // Password confirmation validation
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;
            
            if (password !== confirmation) {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    </script>
</body>
</html> 