<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<div class="row align-items-center g-4"><div class="col-md-6"><section class="lh-hero"><img class="lh-piko" src="<?= esc(base_url('assets/mascot/mascot-wave.svg'),'attr') ?>" alt="Piko"><h1>Halo, Explorer!</h1><p>Little explorers, endless possibilities.</p><p>Akun belajar disiapkan oleh admin bersama pendampingmu. Tidak ada pendaftaran mandiri.</p></section></div><div class="col-md-6"><section class="lh-card"><h2>Masuk ke LearnHub</h2>
<?php if(isset($error)): ?><p role="alert" class="lh-alert lh-error"><?= esc($error) ?></p><?php endif ?>
<?php if(service('request')->getGet('changed')==='1'): ?><p class="lh-alert">Jika password sudah diganti, masuk kembali dengan password baru.</p><?php endif ?>
<form method="post" action="<?= esc(site_url('login'),'attr') ?>" class="d-grid gap-3"><?= csrf_field() ?>
<label>Username<input class="form-control lh-input" name="username" required maxlength="40" autocomplete="username" autocapitalize="none"></label>
<label>Password<input class="form-control lh-input" type="password" name="password" required autocomplete="current-password"></label>
<button class="lh-btn" type="submit">Masuk</button></form></section></div></div>
<?= $this->endSection() ?>
