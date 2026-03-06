<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-primary text-white p-5 text-center position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); pointer-events: none;"></div>
                <div class="position-relative z-1">
                    <?php 
                        $foto = $user['foto'] ? base_url('assets/uploads/profil/' . $user['foto']) : 'https://ui-avatars.com/api/?name='.urlencode($user['nama']).'&background=fff&color=4361ee&bold=true&size=128';
                    ?>
                    <img src="<?= $foto ?>" class="rounded-circle shadow-lg border border-4 border-white mb-3" width="120" height="120" style="object-fit: cover;" alt="Profile">
                    <h3 class="fw-bold mb-1"><?= $user['nama'] ?></h3>
                    <p class="opacity-75 mb-0 text-uppercase letter-spacing-1"><?= $user['jabatan'] ?></p>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <label class="small text-muted text-uppercase fw-bold mb-1">Nomor Induk Pegawai (NIP)</label>
                            <div class="fw-bold text-dark fs-5"><?= $user['nip'] ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <label class="small text-muted text-uppercase fw-bold mb-1">Username</label>
                            <div class="fw-bold text-dark fs-5">@<?= $user['username'] ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <label class="small text-muted text-uppercase fw-bold mb-1">Status Kepegawaian</label>
                            <div class="fw-bold text-success fs-5"><i class="fas fa-check-circle me-1"></i> Aktif</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <label class="small text-muted text-uppercase fw-bold mb-1">Bergabung Sejak</label>
                            <div class="fw-bold text-dark fs-5"><?= date('d F Y', strtotime($user['created_at'])) ?></div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="<?= base_url('pegawai/pengaturan') ?>" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="fas fa-cog me-2"></i> Edit Profil / Pengaturan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
