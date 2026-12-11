<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Aset IT</h2>
    <a href="<?= site_url('aset/create') ?>" class="btn btn-primary">+ Tambah Aset</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode Aset</th>
                <th>Nama Aset</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($asets)): ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data aset.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($asets as $aset): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($aset['kode_aset']) ?></td>
                        <td><?= esc($aset['nama_aset']) ?></td>
                        <td><?= esc($aset['lokasi']) ?></td>
                        <td>
                            <?php if ($aset['kondisi'] === 'Baik'): ?>
                                <span class="badge bg-success">Baik</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Rusak</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($aset['keterangan'] ?? '-') ?></td>
                        <td>
                            <a href="<?= site_url('aset/edit/' . $aset['id']) ?>"
                               class="btn btn-sm btn-warning">Edit</a>

                            <form action="<?= site_url('aset/delete/' . $aset['id']) ?>"
                                  method="post" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus aset ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>