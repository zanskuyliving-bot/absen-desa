<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Absensi Lengkap</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTableRiwayat" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Lokasi Masuk</th>
                        <th>Lokasi Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($riwayat as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d F Y', strtotime($r['tanggal'])) ?></td>
                        <td><?= $r['jam_masuk'] ?></td>
                        <td><?= $r['jam_pulang'] ? $r['jam_pulang'] : '-' ?></td>
                        <td>
                            <a href="https://www.google.com/maps?q=<?= $r['lat_masuk'] ?>,<?= $r['lng_masuk'] ?>" target="_blank" class="text-decoration-none">
                                <i class="fas fa-map-marker-alt text-danger"></i> Lihat
                            </a>
                        </td>
                        <td>
                            <?php if($r['lat_pulang']): ?>
                                <a href="https://www.google.com/maps?q=<?= $r['lat_pulang'] ?>,<?= $r['lng_pulang'] ?>" target="_blank" class="text-decoration-none">
                                    <i class="fas fa-map-marker-alt text-danger"></i> Lihat
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                $today = date('Y-m-d');
                                $now = date('H:i:s');
                                if($r['jam_pulang']): 
                            ?>
                                <span class="badge bg-success">Hadir</span>
                            <?php elseif($r['tanggal'] == $today && $now < "18:00:00"): ?>
                                <span class="badge bg-warning text-dark">Belum Pulang</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Hadir Tidak Lengkap</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        $('#dataTableRiwayat').DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            order: [[ 1, "desc" ]] // Sort by Date Descending
        });
    });
</script>
