<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center px-4">
        <h6 class="m-0 fw-bold text-dark">Daftar Pegawai</h6>
        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-1"></i> Tambah Pegawai
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="dataTable" width="100%" cellspacing="0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold">Pegawai</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">NIP</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Jabatan</th>
                        <th class="py-3 border-0 text-secondary small text-uppercase fw-bold">Username</th>
                        <th class="px-4 py-3 border-0 text-secondary small text-uppercase fw-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pegawai as $p): ?>
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($p['nama']) ?>&background=random&size=40" class="rounded-circle me-3" width="40" height="40">
                                <div>
                                    <div class="fw-bold text-dark"><?= $p['nama'] ?></div>
                                    <div class="small text-muted">Active</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary"><?= $p['nip'] ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $p['jabatan'] ?></span></td>
                        <td class="text-secondary"><?= $p['username'] ?></td>
                        <td class="px-4 text-center">
                            <div class="btn-group shadow-sm rounded-3" role="group">
                                <button class="btn btn-light btn-sm text-warning btn-edit" 
                                    data-id="<?= $p['id'] ?>"
                                    data-nip="<?= $p['nip'] ?>"
                                    data-nama="<?= $p['nama'] ?>"
                                    data-jabatan="<?= $p['jabatan'] ?>"
                                    data-username="<?= $p['username'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                    title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="<?= base_url('admin/pegawai/delete/'.$p['id']) ?>" class="btn btn-light btn-sm text-danger btn-delete" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Pegawai Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/pegawai/store') ?>" method="post">
                <div class="modal-body p-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="nip" placeholder="NIP" required>
                        <label>NIP</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                        <label>Nama Lengkap</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="jabatan" placeholder="Jabatan" required>
                        <label>Jabatan</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="username" placeholder="Username" required>
                        <label>Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                        <label>Password</label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Pegawai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/pegawai/update') ?>" method="post">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="nip" id="edit_nip" placeholder="NIP" required>
                        <label>NIP</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="nama" id="edit_nama" placeholder="Nama Lengkap" required>
                        <label>Nama Lengkap</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="jabatan" id="edit_jabatan" placeholder="Jabatan" required>
                        <label>Jabatan</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="username" id="edit_username" placeholder="Username" required>
                        <label>Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password (Kosongkan jika tidak ubah)">
                        <label>Password (Opsional)</label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Handling Edit Modal Data
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_id').value = this.dataset.id;
                document.getElementById('edit_nip').value = this.dataset.nip;
                document.getElementById('edit_nama').value = this.dataset.nama;
                document.getElementById('edit_jabatan').value = this.dataset.jabatan;
                document.getElementById('edit_username').value = this.dataset.username;
            });
        });

        // Delete Confirmation
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                Swal.fire({
                    title: 'Apakah anda yakin?',
                    text: "Data pegawai akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                })
            });
        });
    });
</script>
