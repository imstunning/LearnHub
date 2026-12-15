<?= $this->include('components/lh_head') ?>
<body class="lh-production <?= ($user['role']??'')==='admin'?'lh-admin':'lh-explorer' ?>">
<a class="lh-skip" href="#main">Lewati navigasi</a>
<?php $role=$user['role']??null; $ready=isset($user)&&!(int)$user['must_change_password']; $isAdmin=$role==='admin'; $root=$isAdmin?'admin':'explorer'; $here=trim(service('request')->getUri()->getPath(),'/'); if($ready&&$here==='password/change')$here=$root.'/profile';
$nav=$ready?($isAdmin?['admin'=>'Ringkasan','admin/users'=>'Akun Explorer','admin/catalog'=>'Konten','admin/submissions'=>'Tugas','admin/reports'=>'Laporan','admin/profile'=>'Profil']:['explorer'=>'Beranda','explorer/learn'=>'Explore Worlds','explorer/discovery'=>'Discovery Map','explorer/progress'=>'Progres','explorer/profile'=>'Profil']):[]; ?>
<header class="lh-nav"><nav class="lh-nav-inner" aria-label="Navigasi utama"><a href="<?= esc(site_url($ready?$root:'/'),'attr') ?>"><img class="lh-logo" src="<?= esc(base_url('assets/logo/logo-horizontal.svg'),'attr') ?>" alt="LearnHub"></a>
<?php if(!$isAdmin||!$ready): ?><div class="lh-nav-links">
<?php foreach($nav as $p=>$label): ?><a <?= $here===$p?'aria-current="page"':'' ?> href="<?= esc(site_url(strtok($p,'#')).(str_contains($p,'#')?'#'.substr(strstr($p,'#'),1):''),'attr') ?>"><?= esc($label) ?></a><?php endforeach ?>
<?php if(!isset($user)): ?><a href="<?= esc(site_url('/'),'attr') ?>">Beranda</a><a href="<?= esc(site_url('login'),'attr') ?>">Masuk</a><?php endif ?>
</div><?php endif ?>
<?php if(isset($user)): ?><div class="lh-account-tools"><span class="lh-user-label"><?= esc($user['nickname']) ?></span><?php if($ready&&$isAdmin): ?><a class="lh-profile-link" href="<?= esc(site_url($root.'/profile'),'attr') ?>" aria-label="Buka profil"><?= $isAdmin?'Profil':'Akun saya' ?></a><?php endif ?><form method="post" action="<?= esc(site_url('logout'),'attr') ?>" class="m-0"><?= csrf_field() ?><button class="lh-btn lh-btn-secondary" type="submit">Keluar</button></form></div><?php endif ?>
</nav></header>
<?php if($isAdmin&&$ready): ?><div class="lh-admin-frame"><aside class="lh-admin-menu"><p class="lh-eyebrow">Educator workspace</p><nav aria-label="Navigasi admin"><?php foreach($nav as $p=>$label): ?><a <?= ($here===$p||($p!=='admin'&&str_starts_with($here,$p.'/')))?'aria-current="page"':'' ?> href="<?= esc(site_url(strtok($p,'#')).(str_contains($p,'#')?'#'.substr(strstr($p,'#'),1):''),'attr') ?>"><?= esc($label) ?></a><?php endforeach ?></nav><p class="lh-muted small">Kelola pembelajaran dengan aman.</p></aside><?php endif ?>
<main class="lh-wrap lh-main" id="main"><?= $this->include('components/lh_messages') ?><?= $this->renderSection('content') ?></main>
<?php if($isAdmin&&$ready): ?></div><?php endif ?>
<?= $this->include('components/lh_footer') ?>
