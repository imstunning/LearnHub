<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<a href="<?= esc(site_url('admin/users'),'attr') ?>">← Daftar akun</a><h1 class="my-3"><?= $target?'Detail akun Explorer':'Buat akun Explorer' ?></h1>
<section class="lh-card mb-4"><p>Role: Explorer <?= $target?' · Status: '.esc($target['status']):'' ?></p>
<?php if(!$target||$target['status']!=='deleting'): ?><form method="post" class="d-grid gap-3" action="<?= esc(site_url('admin/users'.($target?'/'.$target['id']:'')),'attr') ?>"><?= csrf_field() ?>
<label>Username<input class="form-control lh-input" name="username" required minlength="3" maxlength="40" pattern="[a-z0-9_]+" value="<?= esc($target['username']??'','attr') ?>"></label>
<label>Nickname<input class="form-control lh-input" name="nickname" required maxlength="40" value="<?= esc($target['nickname']??'','attr') ?>"></label>
<?php if($target): ?><input type="hidden" name="updated_at" value="<?= esc($target['updated_at'],'attr') ?>"><?php else: ?><label><input required type="checkbox" name="guardian_verified" value="1"> Permintaan pendamping sudah diverifikasi secara offline.</label><p>Password sementara dibuat otomatis dan ditampilkan satu kali.</p><?php endif ?>
<button class="lh-btn" type="submit"><?= $target?'Simpan perubahan':'Buat akun' ?></button></form><?php endif ?></section>
<?php if($target): ?>
<section class="lh-card"><h2>Kelola akses akun</h2><p>Wajib ganti password: <?= (int)$target['must_change_password']?'Ya':'Tidak' ?></p><p>Reset, nonaktifkan, aktifkan kembali dan hapus akan mencabut sesi lama.</p>
<?php $actions=match($target['status']){'active'=>['reset'=>'Reset password','deactivate'=>'Nonaktifkan','delete'=>'Hapus akun'],'inactive'=>['reactivate'=>'Aktifkan kembali + reset','delete'=>'Hapus akun'],default=>['delete'=>'Coba ulang penghapusan']};foreach($actions as $action=>$label): ?>
<form method="post" action="<?= esc(site_url('admin/users/'.$target['id'].'/'.$action),'attr') ?>" class="border-top pt-3 mt-3 d-grid gap-2"><?= csrf_field() ?><input type="hidden" name="session_version" value="<?= esc((string)$target['session_version'],'attr') ?>"><h3><?= esc($label) ?></h3>
<label><input type="checkbox" name="guardian_verified" value="1" required> Permintaan pendamping telah diverifikasi offline.</label>
<label><input type="checkbox" name="confirmed" value="1" required> Saya mengonfirmasi tindakan ini.</label>
<?php if($action==='delete'): ?><p class="lh-alert lh-error">Permanen: hapus akun, rekam belajar, dan file terkait. Tidak dapat diaktifkan kembali.</p><label>Ketik username <strong><?= esc($target['username']) ?></strong><input name="confirm_username" class="form-control lh-input" required autocomplete="off"></label><?php endif ?>
<button class="lh-btn <?= $action==='delete'?'lh-btn-danger':'lh-btn-secondary' ?>" type="submit"><?= esc($label) ?></button></form>
<?php endforeach ?></section><?php endif ?>
<?= $this->endSection() ?>
