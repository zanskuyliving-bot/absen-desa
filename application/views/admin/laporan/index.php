<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-0 py-3 px-4">
        <h6 class="m-0 fw-bold text-dark"><i class="fas fa-filter me-2 text-primary"></i>Filter Laporan</h6>
    </div>
    <div class="card-body px-4 pb-4">
        <form action="" method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted text-uppercase fw-bold">Tanggal Mulai</label>
                <input type="date" class="form-control bg-light border-0" name="start_date" value="<?= $start_date ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted text-uppercase fw-bold">Tanggal Akhir</label>
                <input type="date" class="form-control bg-light border-0" name="end_date" value="<?= $end_date ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted text-uppercase fw-bold">Pegawai</label>
                <select class="form-select bg-light border-0" name="user_id">
                    <option value="">Semua Pegawai</option>
                    <?php foreach($pegawai as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ($selected_user == $p['id']) ? 'selected' : '' ?>>
                            <?= $p['nama'] ?> (<?= $p['nip'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm"><i class="fas fa-search me-1"></i> Tampilkan</button>
                    <a href="<?= base_url('admin/laporan/export?start_date='.$start_date.'&end_date='.$end_date.'&user_id='.$selected_user) ?>" target="_blank" class="btn btn-success w-100 shadow-sm"><i class="fas fa-file-excel me-1"></i> Excel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold text-dark">Hasil Laporan & Rekapitulasi</h6>
        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"><?= count($laporan) ?> Data Ditemukan</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="dataTableLaporan" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold">No</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Tanggal</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Pegawai</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Status</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Jam Masuk</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Jam Pulang</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Lokasi</th>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($laporan as $row): ?>
                    <tr>
                        <td class="px-4 text-secondary"><?= $no++ ?></td>
                        <td class="fw-semibold text-dark"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2 bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 32px; height: 32px; font-size: 12px;">
                                    <?= substr($row['nama'], 0, 1) ?>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;"><?= $row['nama'] ?></div>
                                    <div class="small text-muted" style="font-size: 0.75rem;"><?= $row['nip'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 <?= $row['status_class'] ?>"><?= $row['status_text'] ?></span>
                        </td>
                        <td class="text-secondary font-monospace"><?= $row['jam_masuk'] ?></td>
                        <td class="text-secondary font-monospace"><?= ($row['jam_pulang'] == '-') ? '-' : $row['jam_pulang'] ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <?php if($row['lat_masuk']): ?>
                                    <a href="https://www.google.com/maps?q=<?= $row['lat_masuk'] ?>,<?= $row['lng_masuk'] ?>" target="_blank" class="btn btn-sm btn-info text-white rounded-circle shadow-sm" title="Lokasi Masuk" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-map-marker-alt" style="font-size: 12px;"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <?php if($row['lat_pulang']): ?>
                                    <a href="https://www.google.com/maps?q=<?= $row['lat_pulang'] ?>,<?= $row['lng_pulang'] ?>" target="_blank" class="btn btn-sm btn-warning text-white rounded-circle shadow-sm" title="Lokasi Pulang" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-home" style="font-size: 12px;"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-4">
                            <?php if($row['lat_masuk']): ?>
                                <button class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 border btn-detail-map" 
                                    data-lat-masuk="<?= $row['lat_masuk'] ?>" 
                                    data-lng-masuk="<?= $row['lng_masuk'] ?>"
                                    data-lat-pulang="<?= $row['lat_pulang'] ?>"
                                    data-lng-pulang="<?= $row['lng_pulang'] ?>"
                                    data-nama="<?= $row['nama'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#mapModal">
                                    <i class="fas fa-eye me-1"></i> Detail
                                </button>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Map Modal -->
<div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-map-marked-alt me-2"></i>Lokasi Absensi: <span id="modalNamaPegawai" class="fw-normal"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalMap" style="height: 450px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mapButtons = document.querySelectorAll('.btn-detail-map');
        let map = null;

        mapButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const latMasuk = this.dataset.latMasuk;
                const lngMasuk = this.dataset.lngMasuk;
                const latPulang = this.dataset.latPulang;
                const lngPulang = this.dataset.lngPulang;
                const nama = this.dataset.nama;

                document.getElementById('modalNamaPegawai').textContent = nama;

                // Initialize map after modal is shown
                const mapModal = document.getElementById('mapModal');
                mapModal.addEventListener('shown.bs.modal', function () {
                    if (map) {
                        map.remove();
                    }

                    map = L.map('modalMap').setView([latMasuk, lngMasuk], 15);

                    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                        maxZoom: 19
                    }).addTo(map);

                    // Marker Masuk (Green)
                    const greenIcon = new L.Icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    });

                    L.marker([latMasuk, lngMasuk], {icon: greenIcon}).addTo(map)
                        .bindPopup("<b>Absen Masuk</b><br>Lokasi: " + latMasuk + ", " + lngMasuk)
                        .openPopup();

                    // Marker Pulang (Orange) if exists
                    if (latPulang && lngPulang) {
                        const orangeIcon = new L.Icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-orange.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        });

                        L.marker([latPulang, lngPulang], {icon: orangeIcon}).addTo(map)
                            .bindPopup("<b>Absen Pulang</b><br>Lokasi: " + latPulang + ", " + lngPulang);
                        
                        // Fit bounds to show both markers
                        const bounds = L.latLngBounds([
                            [latMasuk, lngMasuk],
                            [latPulang, lngPulang]
                        ]);
                        map.fitBounds(bounds, {padding: [50, 50]});
                    }
                }, {once: true}); // Ensure event listener is attached only once per click/modal show cycle if possible, or handle cleanup
            });
        });
    });
</script>
