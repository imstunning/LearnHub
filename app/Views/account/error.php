<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<section class="lh-card"><h1>Permintaan belum berhasil</h1><p role="alert" class="lh-alert lh-error"><?= esc($message) ?></p><p>Gunakan kembali navigasi akun. Jangan mengirim ulang password melalui chat.</p><a class="lh-btn" href="<?= esc(site_url('login'),'attr') ?>">Kembali ke akun</a></section>
<?= $this->endSection() ?>
