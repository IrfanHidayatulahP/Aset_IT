<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h2><?= esc($title) ?></h2>

<?php
    $errors = session()->getFlashdata('errors') ?? [];
    $old = session()->getFlashdata('old') ?? [];
    $val = function (string $field) use ($old, $aset) {
        return $old[$field] ?? ($aset[$field] ?? '');
    };
?>

<?= form_open($action) ?>

<div class="mb-3">
    <label for="kode_aset" class="form-label">Kode Aset <span class="text-danger">*</span></label>
    <input type="text" name="kode_aset" id="kode_aset"
           class="form-control <?= isset($errors['kode_aset']) ? 'is-invalid' : '' ?>"
           value="<?= esc($val('kode_aset')) ?>" placeholder="Contoh: PC-001">
    <?php if (isset($errors['kode_aset'])): ?>
        <div class="invalid-feedback"><?= esc($errors['kode_aset']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="nama_aset" class="form-label">Nama Aset <span class="text-danger">*</span></label>
    <input type="text" name="nama_aset" id="nama_aset"
           class="form-control <?= isset($errors['nama_aset']) ? 'is-invalid' : '' ?>"
           value="<?= esc($val('nama_aset')) ?>">
    <?php if (isset($errors['nama_aset'])): ?>
        <div class="invalid-feedback"><?= esc($errors['nama_aset']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
    <input type="text" name="lokasi" id="lokasi"
           class="form-control <?= isset($errors['lokasi']) ? 'is-invalid' : '' ?>"
           value="<?= esc($val('lokasi')) ?>" placeholder="Contoh: Ruang Rekam Medis">
    <?php if (isset($errors['lokasi'])): ?>
        <div class="invalid-feedback"><?= esc($errors['lokasi']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
    <select name="kondisi" id="kondisi"
            class="form-select <?= isset($errors['kondisi']) ? 'is-invalid' : '' ?>">
        <option value="">-- Pilih Kondisi --</option>
        <option value="Baik" <?= $val('kondisi') === 'Baik' ? 'selected' : '' ?>>Baik</option>
        <option value="Rusak" <?= $val('kondisi') === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
    </select>
    <?php if (isset($errors['kondisi'])): ?>
        <div class="invalid-feedback"><?= esc($errors['kondisi']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea name="keterangan" id="keterangan" rows="3" class="form-control"><?= esc($val('keterangan')) ?></textarea>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('aset') ?>" class="btn btn-secondary">Batal</a>
</div>

<?= form_close() ?>

<?= $this->endSection() ?>