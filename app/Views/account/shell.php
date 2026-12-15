<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<section class="lh-hero"><p class="lh-eyebrow">Step 06A · <?= esc($area) ?></p><h1>Halo, <?= esc($user['nickname']) ?>!</h1><p>Login dan hak akses berhasil diverifikasi. Gunakan menu berikut untuk menguji fitur backend. Desain final belum diterapkan.</p>
<a class="lh-btn" href="<?= esc(site_url($area==='Admin'?'admin/users':'explorer/profile'),'attr') ?>"><?= $area==='Admin'?'Kelola akun Explorer':'Profilku' ?></a></section>
<div class="d-flex flex-wrap gap-2 my-3">
<?php if($user['role']==='admin'): ?>
<a class="lh-btn" href="<?= esc(site_url('admin/catalog'),'attr') ?>">Kelola konten</a>
<a class="lh-btn" href="<?= esc(site_url('admin/submissions'),'attr') ?>">Penilaian tugas</a>
<a class="lh-btn" href="<?= esc(site_url('admin/reports'),'attr') ?>">Laporan</a>
<?php else: ?>
<a class="lh-btn" href="<?= esc(site_url('explorer/learn'),'attr') ?>">Explore Worlds</a>
<a class="lh-btn" href="<?= esc(site_url('explorer/discovery'),'attr') ?>">Discovery Map</a>
<?php endif ?>
</div>
<?= $this->endSection() ?>
