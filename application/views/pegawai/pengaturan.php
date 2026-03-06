<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger d-flex align-items-center mb-4 rounded-3 shadow-sm">
                <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
                <div><?= $this->session->flashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success d-flex align-items-center mb-4 rounded-3 shadow-sm">
                <i class="fas fa-check-circle me-3 fa-lg"></i>
                <div><?= $this->session->flashdata('success') ?></div>
            </div>
        <?php endif; ?>

        <!-- Ganti Foto -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h6 class="fw-bold m-0 text-dark"><i class="fas fa-camera me-2 text-primary"></i> Foto Profil</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('pegawai/update_foto') ?>" method="post" enctype="multipart/form-data">
                    <div class="d-flex align-items-center mb-4">
                        <?php 
                            $foto = $user['foto'] ? base_url('assets/uploads/profil/' . $user['foto']) : 'https://ui-avatars.com/api/?name='.urlencode($user['nama']).'&background=4361ee&color=fff&bold=true&size=128';
                        ?>
                        <img src="<?= $foto ?>" class="rounded-circle shadow-sm me-4" width="80" height="80" style="object-fit: cover;" alt="Current Profile">
                        <div>
                            <label for="foto" class="form-label small text-muted">Upload foto baru (JPG/PNG, Max 2MB)</label>
                            <input class="form-control form-control-sm" type="file" id="foto" name="foto" required>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Upload Foto</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ganti Password -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h6 class="fw-bold m-0 text-dark"><i class="fas fa-lock me-2 text-primary"></i> Ganti Password</h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('pegawai/update_password') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Password Lama</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Password Baru</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="6">
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Update Password</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
