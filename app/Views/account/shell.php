<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<section class="lh-hero"><p class="lh-eyebrow">Step 06A · <?= esc($area) ?></p><h1>Halo, <?= esc($user['nickname']) ?>!</h1><p>Login dan hak akses berhasil diverifikasi. Ini halaman sementara, belum dashboard atau onboarding lengkap.</p>
<a class="lh-btn" href="<?= esc(site_url($area==='Admin'?'admin/users':'explorer/profile'),'attr') ?>"><?= $area==='Admin'?'Kelola akun Explorer':'Profilku' ?></a></section>
<?= $this->endSection() ?>
