<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<section class="lh-card mx-auto" style="max-width:620px"><h1><?= (int)$user['must_change_password']?'Buat password baru':'Ganti password' ?></h1><p>Gunakan minimal 12 karakter. Setelah berhasil, masuk kembali dengan password baru.</p>
<?php if(isset($error)): ?><p role="alert" class="lh-alert lh-error"><?= esc($error) ?></p><?php endif ?>
<form method="post" action="<?= esc(site_url('password/change'),'attr') ?>" class="d-grid gap-3"><?= csrf_field() ?>
<label>Password saat ini<input type="password" name="current_password" autocomplete="current-password" class="form-control lh-input" required></label>
<label>Password baru<input type="password" name="new_password" autocomplete="new-password" class="form-control lh-input" required minlength="12"></label>
<label>Konfirmasi password baru<input type="password" name="confirmation" autocomplete="new-password" class="form-control lh-input" required minlength="12"></label>
<button class="lh-btn" type="submit">Simpan dan masuk kembali</button></form></section>
<?= $this->endSection() ?>
