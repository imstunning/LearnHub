<?php foreach (['success','error'] as $kind): $message = session()->getFlashdata($kind); if (is_string($message) && $message !== ''): ?>
<div class="lh-alert lh-<?= esc($kind,'attr') ?> mb-3" role="<?= $kind==='error'?'alert':'status' ?>"><?= esc($message) ?></div>
<?php endif; endforeach; ?>
