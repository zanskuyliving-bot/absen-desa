    <div class="topbar d-flex align-items-center justify-content-between px-4 py-3">
        <div class="d-flex align-items-center">
            <button class="btn btn-light text-primary shadow-sm rounded-circle me-3 d-lg-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div>
                <h5 class="m-0 fw-bold text-dark"><?= isset($page_title) ? $page_title : 'Dashboard' ?></h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb m-0 small">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= isset($page_title) ? $page_title : 'Overview' ?></li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- Notifications (Mockup) -->
            <div class="dropdown d-none d-sm-block">
                <a href="#" class="btn btn-light rounded-circle shadow-sm position-relative text-secondary" id="dropdownNotif" data-bs-toggle="dropdown">
                    <i class="far fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="width: 300px;">
                    <li><h6 class="dropdown-header text-uppercase small fw-bold">Notifikasi</h6></li>
                    <li><a class="dropdown-item py-2 small" href="#"><i class="fas fa-info-circle text-primary me-2"></i> Selamat datang di sistem baru!</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 small text-center text-primary" href="#">Lihat Semua</a></li>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle no-arrow" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php 
                        $foto_profil = $this->session->userdata('foto');
                        if($foto_profil && file_exists('./assets/uploads/profil/'.$foto_profil)) {
                            $img_src = base_url('assets/uploads/profil/'.$foto_profil);
                        } else {
                            $img_src = 'https://ui-avatars.com/api/?name='.urlencode($this->session->userdata('nama')).'&background=4361ee&color=fff&bold=true';
                        }
                    ?>
                    <img src="<?= $img_src ?>" alt="Profile" class="rounded-circle shadow-sm" width="40" height="40" style="object-fit: cover;">
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 animate-up" aria-labelledby="dropdownUser1" style="min-width: 200px;">
                    <li class="px-3 py-2">
                        <div class="d-flex align-items-center">
                            <img src="<?= $img_src ?>" alt="Profile" class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">
                            <div>
                                <div class="fw-bold text-dark"><?= $this->session->userdata('nama') ?></div>
                                <div class="small text-muted text-uppercase" style="font-size: 0.7rem;"><?= $this->session->userdata('role') ?></div>
                            </div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url($this->session->userdata('role') == 'admin' ? 'admin/profil' : 'pegawai/profil') ?>"><i class="far fa-user me-2 text-muted"></i> Profil Saya</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url($this->session->userdata('role') == 'admin' ? 'admin/pengaturan' : 'pegawai/pengaturan') ?>"><i class="fas fa-cog me-2 text-muted"></i> Pengaturan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger fw-semibold" href="#" onclick="confirmLogout()"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="container-fluid p-4">
