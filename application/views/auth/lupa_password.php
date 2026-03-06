<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - Sistem Absensi Desa Panyadap</title>
    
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
        <div class="row g-0 h-100 justify-content-center align-items-center bg-light">
            
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate-up">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="fas fa-lock-open fa-3x"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Lupa Password?</h3>
                            <p class="text-muted small">Jangan khawatir, kami siap membantu Anda.</p>
                        </div>

                        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark text-start mb-4 rounded-3 p-3">
                            <div class="d-flex">
                                <i class="fas fa-info-circle mt-1 me-3 text-warning"></i>
                                <div>
                                    <h6 class="fw-bold small text-uppercase mb-1">Informasi Keamanan</h6>
                                    <p class="mb-0 small opacity-75">
                                        Saat ini sistem reset password mandiri dinonaktifkan untuk alasan keamanan database kepegawaian.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="text-start mb-4">
                            <p class="mb-3 text-dark fw-medium">Silakan hubungi Administrator untuk mereset password Anda:</p>
                            
                            <div class="d-flex align-items-center p-3 border rounded-3 bg-white mb-2">
                                <div class="bg-light rounded-circle p-2 me-3">
                                    <i class="fas fa-user-shield text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark small">IT Administrator</div>
                                    <div class="text-muted small" style="font-size: 0.75rem;">Kantor Desa Panyadap</div>
                                </div>
                            </div>
                        </div>

                        <a href="<?= base_url('auth') ?>" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-sm">
                            <i class="fas fa-arrow-left me-2"></i> KEMBALI KE LOGIN
                        </a>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">
                        &copy; <?= date('Y') ?> Desa Panyadap
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>