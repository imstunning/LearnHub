<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<section id="password" class="lh-card lh-password-page"><p class="lh-eyebrow">Keamanan akun</p><h1><?= (int)$user['must_change_password']?'Buat password baru':'Ganti password' ?></h1><?php if((int)$user['must_change_password']): ?><p>Ini langkah pertama sebelum kamu mulai menggunakan LearnHub.</p><?php endif ?><?= $this->include('components/lh_password_form') ?></section>
<?= $this->endSection() ?>
