<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Sistem Absensi Desa Panyadap</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="<?= base_url('assets/css/custom-style.css') ?>" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1e293b; /* Slate 800 - Admin Dark */
            --primary-hover: #0f172a;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            box-shadow: 0 4px 10px rgba(30, 41, 59, 0.3);
            border: none;
        }
        .btn-primary:hover {
            box-shadow: 0 6px 15px rgba(30, 41, 59, 0.4);
            transform: translateY(-1px);
        }
        .text-primary {
            color: #1e293b !important;
        }
        .bg-primary {
            background-color: #1e293b !important;
        }
        .login-image {
            background: url('https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center center no-repeat;
            background-size: cover;
            position: relative;
        }
        .login-image::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.9));
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0 login-container">
        <div class="row g-0 h-100">
            <!-- Left Side: Image & Branding (Admin Theme) -->
            <div class="col-lg-7 d-none d-lg-block login-image">
                <div class="d-flex flex-column justify-content-center h-100 p-5 position-relative" style="z-index: 2;">
                    <div class="mb-5 animate-up">
                        <div class="d-inline-flex align-items-center justify-content-center border border-white border-opacity-25 rounded-circle p-3 mb-4">
                            <i class="fas fa-user-shield fa-2x text-white"></i>
                        </div>
                        <h1 class="display-4 fw-bold text-white">Administrator<br>Portal</h1>
                        <p class="lead text-white opacity-75 mt-3">Akses manajemen sistem absensi, data pegawai, dan laporan rekapitulasi.</p>
                    </div>
                    
                    <div class="mt-auto animate-up delay-200">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-white bg-opacity-10 p-2 rounded-circle me-3">
                                <i class="fas fa-database text-white"></i>
                            </div>
                            <span>Manajemen Data Terpusat</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-10 p-2 rounded-circle me-3">
                                <i class="fas fa-cogs text-white"></i>
                            </div>
                            <span>Konfigurasi Sistem Penuh</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="col-lg-5 bg-white d-flex flex-column justify-content-center position-relative">
                <!-- Back to User Login -->
                <div class="position-absolute top-0 end-0 p-4">
                    <a href="<?= base_url('auth') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-left me-2"></i> Login Pegawai
                    </a>
                </div>

                <div class="login-content animate-up delay-100">
                    <div class="text-center mb-5 d-lg-none">
                        <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                        <h2 class="fw-bold">Admin Portal</h2>
                    </div>

                    <div class="mb-5">
                        <span class="badge bg-dark text-white mb-2 px-3 py-2 rounded-pill">ADMINISTRATOR ONLY</span>
                        <h3 class="fw-bold text-dark mb-2 mt-2">Login Admin</h3>
                        <p class="text-muted">Masukkan kredensial administrator untuk melanjutkan.</p>
                    </div>

                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <div><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/login_admin') ?>" method="post">
                        <div class="floating-label-group">
                            <input type="text" class="form-control" id="username" name="username" placeholder=" " required autofocus>
                            <label for="username"><i class="fas fa-user-shield me-2"></i>Username Admin</label>
                        </div>
                        
                        <div class="floating-label-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                            <label for="password"><i class="fas fa-key me-2"></i>Password</label>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label text-muted small" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 mb-4 fs-6">
                            MASUK DASHBOARD
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-0">
                            &copy; <?= date('Y') ?> Desa Panyadap <span class="mx-2">|</span> Admin Access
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