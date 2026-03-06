<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Absensi Desa Panyadap</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/custom-style.css') ?>" rel="stylesheet">
</head>
<body>
    <div class="container-fluid p-0 login-container">
        <div class="row g-0 h-100">
            <!-- Left Side: Image & Branding -->
            <div class="col-lg-7 d-none d-lg-block login-image">
                <div class="d-flex flex-column justify-content-center h-100 p-5 text-white position-relative" style="z-index: 2;">
                    <div class="mb-5 animate-up">
                        <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                        <h1 class="display-4 fw-bold">Absensi Digital<br>Desa Panyadap</h1>
                        <p class="lead opacity-75 mt-3">Sistem pencatatan kehadiran modern, akurat, dan transparan untuk kinerja aparatur desa yang lebih baik.</p>
                    </div>
                    
                    <div class="mt-auto animate-up delay-200">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white bg-opacity-25 p-2 rounded-circle me-3">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <span>Geolokasi Presisi Tanpa Batas Radius</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white bg-opacity-25 p-2 rounded-circle me-3">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <span>Monitoring Real-time Dashboard</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-25 p-2 rounded-circle me-3">
                                <i class="fas fa-file-export text-white"></i>
                            </div>
                            <span>Laporan Otomatis Terintegrasi</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="col-lg-5 bg-white d-flex flex-column justify-content-center">
                <div class="login-content animate-up delay-100">
                    <div class="text-center mb-5 d-lg-none">
                        <i class="fas fa-map-marker-alt fa-3x text-primary mb-3"></i>
                        <h2 class="fw-bold">Absensi Desa</h2>
                    </div>

                    <div class="mb-5">
                        <h3 class="fw-bold text-dark mb-2">Selamat Datang Kembali!</h3>
                        <p class="text-muted">Silakan masukkan kredensial Anda untuk mengakses sistem.</p>
                    </div>

                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <div><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/login') ?>" method="post">
                        <div class="floating-label-group">
                            <input type="text" class="form-control" id="username" name="username" placeholder=" " required autofocus>
                            <label for="username"><i class="fas fa-user me-2"></i>Username</label>
                        </div>
                        
                        <div class="floating-label-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                            <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label text-muted small" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                            <a href="<?= base_url('auth/lupa_password') ?>" class="text-primary small text-decoration-none fw-semibold">Lupa Password?</a>
                        </div>
                        
                        <div class="mb-4 text-center">
                            <a href="<?= base_url('auth/admin') ?>" class="text-muted small text-decoration-none hover-primary">
                                <i class="fas fa-user-shield me-1"></i> Login Sebagai Admin
                            </a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 mb-4 fs-6">
                            MASUK SEKARANG
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">
                            &copy; <?= date('Y') ?> Desa Panyadap
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
