<nav class="sidebar d-flex flex-column" id="sidebar">
    <div class="sidebar-brand d-flex align-items-center justify-content-center">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; box-shadow: 0 4px 10px rgba(67, 97, 238, 0.4);">
            <i class="fas fa-map-marker-alt fa-sm"></i>
        </div>
        <span class="sidebar-brand-text">ABSENSI<span class="text-primary">DESA</span></span>
    </div>

    <!-- User Profile Widget in Sidebar -->
    <div class="px-4 py-3 mb-2">
        <div class="d-flex align-items-center p-3 bg-light rounded-3">
            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px; font-weight: bold; font-size: 1.2rem;">
                <?= substr($this->session->userdata('nama'), 0, 1) ?>
            </div>
            <div class="overflow-hidden">
                <div class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;"><?= $this->session->userdata('nama') ?></div>
                <div class="text-muted small text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= $this->session->userdata('role') ?></div>
            </div>
        </div>
    </div>
    
    <div class="sidebar-heading px-4 mt-2 mb-2 text-muted text-uppercase small fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</div>

    <ul class="nav flex-column px-2">
        <?php if($this->session->userdata('role') == 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                    <div class="icon-wrapper text-center" style="width: 24px;">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'pegawai') ? 'active' : '' ?>" href="<?= base_url('admin/pegawai') ?>">
                    <div class="icon-wrapper text-center" style="width: 24px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <span>Data Pegawai</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == 'laporan') ? 'active' : '' ?>" href="<?= base_url('admin/laporan') ?>">
                    <div class="icon-wrapper text-center" style="width: 24px;">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <span>Laporan Absensi</span>
                </a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(1) == 'pegawai' && $this->uri->segment(2) == '') ? 'active' : '' ?>" href="<?= base_url('pegawai') ?>">
                    <div class="icon-wrapper text-center" style="width: 24px;">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <span>Absensi Saya</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($this->uri->segment(2) == 'riwayat') ? 'active' : '' ?>" href="<?= base_url('pegawai/riwayat') ?>">
                    <div class="icon-wrapper text-center" style="width: 24px;">
                        <i class="fas fa-history"></i>
                    </div>
                    <span>Riwayat Absensi</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <div class="mt-auto px-4 pb-4">
        <div class="d-grid">
            <button onclick="confirmLogout()" class="btn btn-danger bg-danger bg-opacity-10 text-danger border-0 d-flex align-items-center justify-content-center py-2">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </div>
    </div>
</nav>

<div class="main-content">
