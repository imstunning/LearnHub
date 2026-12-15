<?= $this->extend('layouts/lh_account') ?><?= $this->section('content') ?>
<?php require __DIR__.'/helpers.php'; ?>
<section class="lh-hero lh-split lh-blue">
    <div><p class="lh-eyebrow">Jurnal penemuan</p><h1>Personal Discovery Map</h1><p>Ini tentang pengalamanmu, bukan penilaian bakat. Kamu bebas mengubah pilihan.</p></div>
    <img class="lh-art" src="<?= esc(base_url('assets/discovery/discovery-map-base.svg'),'attr') ?>" alt="Peta tiga dunia belajar">
</section>
<div class="lh-actions lh-discovery-toolbar"><?= $link('explorer/learn','Explore Worlds') ?></div>
<div class="lh-grid lh-grid-3 lh-discovery-worlds">
<?php foreach($data['worlds'] as $w): $id=(int)$w['id']; $feedbacks=array_values(array_filter($w['signals'],static fn($s)=>$s['kind']==='feedback')); ?>
    <section class="lh-card lh-discovery-card">
        <?= $img($w['asset']) ?>
        <h2><?= $e($w['display_title']) ?></h2>
        <div class="lh-discovery-meta">
            <p><?= $w['explored']?'Sudah dijelajahi':($w['enrolled']?'Sedang mulai':'Belum dicoba') ?> · <?= $e($w['done'].'/'.$w['total']) ?> materi aktif selesai</p>
            <p>Sinyal terbaru: <?= $e($w['effective']??'Netral') ?></p>
        </div>
        <div class="lh-discovery-preference">
            <?= str_replace('class="my-2"','class="lh-form-stack"',$form('explorer/world/'.$id.'/interest')) ?>
                <div class="lh-form-field">
                    <label for="world-preference-<?= $id ?>">Preferensi langsung</label>
                    <select id="world-preference-<?= $id ?>" class="form-select" name="value">
                        <?php if($w['publication_status']==='published'): ?><option value="want_try">Ingin mencoba</option><option value="not_interested">Belum tertarik</option><?php endif ?>
                        <option value="delete">Hapus preferensi</option><option value="delete_all">Hapus semua sinyal world</option>
                    </select>
                </div>
                <?= $btn('Simpan pilihan') ?>
            </form>
        </div>
        <?php if($feedbacks): ?>
        <div class="lh-discovery-feedbacks">
            <h3>Feedback materi</h3>
            <?php foreach($feedbacks as $i=>$s): $fid='world-feedback-'.$id.'-'.$i; ?>
            <div class="lh-discovery-feedback-item">
                <p>Feedback materi #<?= $e($s['material_id']) ?>: <?= $e($s['value']) ?></p>
                <?= str_replace('class="my-2"','class="lh-form-stack"',$form('explorer/world/'.$id.'/interest')).$hidden('material',$s['material_id']) ?>
                    <div class="lh-form-field">
                        <label for="<?= $e($fid) ?>">Ubah feedback</label>
                        <select id="<?= $e($fid) ?>" class="form-select" name="value"><option value="love">Seru banget!</option><option value="like">Cukup seru</option><option value="not_interested">Belum tertarik</option><option value="delete">Hapus feedback</option></select>
                    </div>
                    <?= $btn('Simpan') ?>
                </form>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </section>
<?php endforeach ?>
</div>
<section class="lh-card lh-discovery-recommendations"><h2>Saran eksplorasi</h2><?php foreach($data['recommendations'] as $r): ?><p><?= $e($r['world'].' — '.$r['material']['title'].' · '.$r['reason']) ?></p><?php endforeach ?></section>
<?= $this->endSection() ?>
