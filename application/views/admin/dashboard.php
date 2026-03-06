<div class="row g-4 mb-4">
    <!-- Card Total Pegawai -->
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-up">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="text-muted text-uppercase mb-0 fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Pegawai</h6>
                    <div class="icon-shape bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1 text-dark"><?= $total_pegawai ?></h2>
                <small class="text-success fw-semibold"><i class="fas fa-arrow-up me-1"></i>Aktif</small>
            </div>
        </div>
    </div>

    <!-- Card Hadir Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-up">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="text-muted text-uppercase mb-0 fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Hadir Hari Ini</h6>
                    <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-1 text-dark"><?= $hadir_hari_ini ?></h2>
                <div class="progress mt-2" style="height: 4px;">
                    <?php $persentase = ($total_pegawai > 0) ? ($hadir_hari_ini / $total_pegawai) * 100 : 0; ?>
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persentase ?>%"></div>
                </div>
                <small class="text-muted mt-2 d-block"><?= number_format($persentase, 0) ?>% Kehadiran</small>
            </div>
        </div>
    </div>
    
    <!-- Card Tanggal -->
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-up">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="text-muted text-uppercase mb-0 fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Tanggal</h6>
                    <div class="icon-shape bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-calendar"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark"><?= date('d M Y') ?></h4>
                <small class="text-muted"><?= date('l') ?></small>
            </div>
        </div>
    </div>

    <!-- Card Waktu -->
    <div class="col-xl-3 col-md-6">
        <div class="card h-100 border-0 shadow-sm hover-up">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="text-muted text-uppercase mb-0 fw-semibold" style="font-size: 0.75rem; letter-spacing: 0.5px;">Waktu Server</h6>
                    <div class="icon-shape bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1 text-dark" id="serverClock"><?= date('H:i') ?></h4>
                <small class="text-muted">WIB (Asia/Jakarta)</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Peta Sebaran Absensi Hari Ini -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 fw-bold text-dark">Sebaran Lokasi Realtime</h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                        <div class="dropdown-header">Opsi Peta:</div>
                        <a class="dropdown-item" href="#">Refresh</a>
                        <a class="dropdown-item" href="#">Fullscreen</a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="mapDashboard" style="height: 450px; width: 100%; border-radius: 0 0 12px 12px;"></div>
            </div>
        </div>
    </div>

    <!-- Absensi Terbaru -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 py-3">
                <h6 class="m-0 fw-bold text-dark">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if(empty($absensi_terbaru)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-clipboard-list fa-3x text-muted opacity-25"></i>
                            </div>
                            <p class="text-muted small">Belum ada aktivitas hari ini</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($absensi_terbaru as $absen): ?>
                        <div class="list-group-item border-0 px-4 py-3">
                            <div class="d-flex align-items-center">
                                <?php 
                                    if($absen['foto'] && file_exists('./assets/uploads/profil/'.$absen['foto'])) {
                                        $img_src = base_url('assets/uploads/profil/'.$absen['foto']);
                                    } else {
                                        $img_src = 'https://ui-avatars.com/api/?name='.urlencode($absen['nama']).'&background=random&size=40';
                                    }
                                ?>
                                <img src="<?= $img_src ?>" class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;"><?= $absen['nama'] ?></h6>
                                        <small class="text-muted" style="font-size: 0.75rem;"><?= date('H:i', strtotime($absen['created_at'])) ?></small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <?php if($absen['jam_pulang']): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1 me-2" style="font-size: 0.7rem;">Pulang</span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 me-2" style="font-size: 0.7rem;">Masuk</span>
                                        <?php endif; ?>
                                        <small class="text-muted text-truncate" style="max-width: 150px; font-size: 0.8rem;">
                                            <i class="fas fa-map-marker-alt me-1 text-secondary"></i> 
                                            <?= $absen['lat_masuk'] ? substr($absen['lat_masuk'], 0, 7) . '...' : 'Lokasi' ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-center py-3">
                <a href="<?= base_url('admin/laporan') ?>" class="btn btn-light btn-sm text-primary fw-bold w-100">Lihat Semua Laporan</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple Server Clock
    function updateServerClock() {
        const clockElement = document.getElementById('serverClock');
        const now = new Date();
        const options = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
        clockElement.textContent = now.toLocaleTimeString('id-ID', options).replace(/\./g, ':');
    }
    setInterval(updateServerClock, 1000);
</script>
