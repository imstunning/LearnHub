<?= $this->include('components/lh_head') ?>
<body class="<?= ($user['role']??'')==='admin'?'lh-admin':'' ?>">
<a class="lh-skip" href="#main">Lewati navigasi</a>
<header class="lh-nav"><nav class="lh-nav-inner" aria-label="Navigasi akun"><a href="<?= esc(site_url('login'),'attr') ?>"><img class="lh-logo" src="<?= esc(base_url('assets/logo/logo-horizontal.svg'),'attr') ?>" alt="LearnHub"></a>
<div class="lh-nav-links">
<?php if(isset($user)): ?>
<?php if(!(int)$user['must_change_password']): ?>
<a href="<?= esc(site_url($user['role']==='admin'?'admin':'explorer'),'attr') ?>">Beranda</a>
<a href="<?= esc(site_url($user['role']==='admin'?'admin/users':'explorer/profile'),'attr') ?>"><?= $user['role']==='admin'?'Kelola akun':'Profil' ?></a>
<?php endif ?>
<a href="<?= esc(site_url('password/change'),'attr') ?>">Ganti password</a>
<form method="post" action="<?= esc(site_url('logout'),'attr') ?>" class="m-0"><?= csrf_field() ?><button class="lh-btn lh-btn-secondary" type="submit">Keluar</button></form>
<?php else: ?><a href="<?= esc(site_url('login'),'attr') ?>">Masuk</a><?php endif ?>
</div></nav></header>
<main class="lh-wrap" id="main"><?= $this->include('components/lh_messages') ?><?= $this->renderSection('content') ?></main><?= $this->include('components/lh_footer') ?>
