<div class="row justify-content-center">
    <div class="col-lg-5 col-md-7">
        
        <!-- Welcome Header Card -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 bg-primary text-white position-relative">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%); pointer-events: none;"></div>
            <div class="card-body p-4 text-center position-relative z-1">
                <div class="mb-3">
                    <?php 
                        $foto_profil = $this->session->userdata('foto');
                        if($foto_profil && file_exists('./assets/uploads/profil/'.$foto_profil)) {
                            $img_src = base_url('assets/uploads/profil/'.$foto_profil);
                        } else {
                            $img_src = 'https://ui-avatars.com/api/?name='.urlencode($this->session->userdata('nama')).'&background=fff&color=4361ee&bold=true&size=64';
                        }
                    ?>
                    <img src="<?= $img_src ?>" class="rounded-circle shadow-sm mb-3" width="64" height="64" alt="Profile" style="object-fit: cover;">
                    <h5 class="fw-bold mb-0">Halo, <?= explode(' ', $this->session->userdata('nama'))[0] ?>! 👋</h5>
                    <p class="small opacity-75 mb-0"><?= date('l, d F Y') ?></p>
                </div>
                
                <div class="clock-container bg-white bg-opacity-10 rounded-3 p-3 mb-3 backdrop-blur">
                    <h1 class="display-4 fw-bold mb-0" id="realtimeClock" style="font-family: 'Monaco', monospace; letter-spacing: -2px;">00:00:00</h1>
                    <small class="text-uppercase letter-spacing-2" style="font-size: 0.7rem;">Waktu Indonesia Barat</small>
                </div>

                <div id="locationInfo" class="d-flex align-items-center justify-content-center small opacity-75">
                    <div class="spinner-border spinner-border-sm me-2" role="status" id="locationSpinner" style="width: 1rem; height: 1rem;"></div>
                    <span id="locationText">Mencari lokasi...</span>
                </div>
            </div>
        </div>

        <!-- Action Section -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div id="attendanceStatus">
                    <?php if(!$absensi_hari_ini): ?>
                        <div class="text-center mb-4">
                            <span class="badge bg-light text-muted px-3 py-2 rounded-pill border mb-3">Belum Absen</span>
                            <h4 class="fw-bold text-dark">Siap untuk bekerja?</h4>
                            <p class="text-muted small">Silakan absen masuk untuk memulai aktivitas hari ini.</p>
                        </div>
                        <button id="btnAbsen" class="btn btn-primary w-100 py-3 rounded-4 shadow-glow btn-pulse position-relative overflow-hidden">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                                    <i class="fas fa-fingerprint fa-lg"></i>
                                </div>
                                <div class="text-start">
                                    <span class="d-block fw-bold fs-5">ABSEN MASUK</span>
                                    <span class="small opacity-75">Klik untuk konfirmasi kehadiran</span>
                                </div>
                            </div>
                        </button>
                    <?php elseif($absensi_hari_ini['jam_pulang'] == NULL): ?>
                        <div class="text-center mb-4">
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill border border-success border-opacity-25 mb-3">
                                <i class="fas fa-clock me-1"></i> Masuk: <?= $absensi_hari_ini['jam_masuk'] ?>
                            </span>
                            <h4 class="fw-bold text-dark">Selamat Bekerja!</h4>
                            <p class="text-muted small">Jangan lupa absen pulang sebelum meninggalkan kantor.</p>
                        </div>
                        
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 text-center border">
                                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Jam Masuk</small>
                                    <div class="fw-bold fs-5 text-dark"><?= $absensi_hari_ini['jam_masuk'] ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 text-center border opacity-50">
                                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Jam Pulang</small>
                                    <div class="fw-bold fs-5 text-dark">--:--</div>
                                </div>
                            </div>
                        </div>

                        <button id="btnAbsen" class="btn btn-warning w-100 py-3 rounded-4 shadow-sm text-white position-relative overflow-hidden">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                                    <i class="fas fa-sign-out-alt fa-lg"></i>
                                </div>
                                <div class="text-start">
                                    <span class="d-block fw-bold fs-5">ABSEN PULANG</span>
                                    <span class="small opacity-75">Selesaikan pekerjaan hari ini</span>
                                </div>
                            </div>
                        </button>
                    <?php else: ?>
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-check fa-2x"></i>
                            </div>
                            <h4 class="fw-bold text-dark">Sampai Jumpa!</h4>
                            <p class="text-muted small">Anda telah menyelesaikan absensi hari ini.</p>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 text-center border">
                                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Jam Masuk</small>
                                    <div class="fw-bold fs-5 text-dark"><?= $absensi_hari_ini['jam_masuk'] ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded-3 text-center border">
                                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Jam Pulang</small>
                                    <div class="fw-bold fs-5 text-dark"><?= $absensi_hari_ini['jam_pulang'] ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent History Mini -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold m-0">Riwayat Terakhir</h6>
                <a href="<?= base_url('pegawai/riwayat') ?>" class="text-decoration-none small fw-bold text-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-2">
                <div class="list-group list-group-flush">
                    <?php if(empty($riwayat)): ?>
                        <div class="text-center py-4 text-muted small">Belum ada riwayat.</div>
                    <?php else: ?>
                        <?php foreach($riwayat as $r): ?>
                        <div class="list-group-item border-0 d-flex align-items-center px-3 py-3">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <span class="fw-bold text-dark small"><?= date('d', strtotime($r['tanggal'])) ?></span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= date('F Y', strtotime($r['tanggal'])) ?></div>
                                <div class="small text-muted">
                                    <i class="fas fa-clock me-1" style="font-size: 0.7rem;"></i> 
                                    <?= $r['jam_masuk'] ?> - <?= $r['jam_pulang'] ? $r['jam_pulang'] : '...' ?>
                                </div>
                            </div>
                            <div>
                                <?php 
                                    $today = date('Y-m-d');
                                    $now = date('H:i:s');
                                    if($r['jam_pulang']): 
                                ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Hadir</span>
                                <?php elseif($r['tanggal'] == $today && $now < "18:00:00"): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Belum Pulang</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Tidak Lengkap</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .backdrop-blur {
        backdrop-filter: blur(5px);
    }
    .shadow-glow {
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
    }
    .btn-pulse {
        animation: pulse-animation 2s infinite;
    }
    @keyframes pulse-animation {
        0% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(67, 97, 238, 0); }
        100% { box-shadow: 0 0 0 0 rgba(67, 97, 238, 0); }
    }
</style>

<script>
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
        document.getElementById('realtimeClock').innerText = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Re-initialize geolocation script (assuming it's in footer or separate file, but we need to ensure the IDs match)
    // The existing footer likely contains the script logic for #btnAbsen, #locationText, etc.
    // If not, we rely on the previous script which I didn't see fully in the previous read.
    // Let's assume the script for handling clicks is in the footer or needs to be added here if it was inline.
</script>

<!-- Geolocation Logic (Inline to ensure it works with new IDs) -->
<script>
$(document).ready(function() {
    let currentLat = null;
    let currentLng = null;

    if ("geolocation" in navigator) {
        navigator.geolocation.watchPosition(
            function(position) {
                currentLat = position.coords.latitude;
                currentLng = position.coords.longitude;
                $('#locationText').html('<i class="fas fa-map-marker-alt me-1"></i> Lokasi Terkunci');
                $('#locationSpinner').hide();
                $('#btnAbsen').prop('disabled', false);
            },
            function(error) {
                let msg = "Gagal mendapatkan lokasi.";
                switch(error.code) {
                    case error.PERMISSION_DENIED: msg = "Izin lokasi ditolak."; break;
                    case error.POSITION_UNAVAILABLE: msg = "Informasi lokasi tidak tersedia."; break;
                    case error.TIMEOUT: msg = "Waktu permintaan lokasi habis."; break;
                }
                $('#locationText').html('<i class="fas fa-exclamation-triangle me-1 text-danger"></i> ' + msg);
                $('#locationSpinner').hide();
                // Tetap disable tombol jika lokasi wajib
                // $('#btnAbsen').prop('disabled', true); 
            },
            { enableHighAccuracy: true }
        );
    } else {
        $('#locationText').text("Browser tidak mendukung geolokasi.");
    }

    $('#btnAbsen').click(function() {
        if (!currentLat || !currentLng) {
            Swal.fire({
                icon: 'error',
                title: 'Lokasi Belum Ditemukan',
                text: 'Mohon tunggu hingga lokasi Anda terdeteksi.',
            });
            return;
        }

        const btn = $(this);
        const originalContent = btn.html();
        btn.prop('disabled', true).html('<div class="spinner-border spinner-border-sm me-2"></div> Memproses...');

        $.ajax({
            url: '<?= base_url('pegawai/submit_absensi') ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                lat: currentLat,
                lng: currentLng
            },
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: response.message,
                    });
                    btn.prop('disabled', false).html(originalContent);
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan pada server.',
                });
                btn.prop('disabled', false).html(originalContent);
            }
        });
    });
});
</script>