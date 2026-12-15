<?php
// Loaded once per view. All strings escaped, including database content.
$e=static fn($v)=>esc((string)$v);
$url=static fn($p)=>esc(site_url($p),'attr');
$form=static fn($p)=>'<form method="post" action="'.esc(site_url($p),'attr').'" class="my-2">'.csrf_field();
$hidden=static fn($n,$v)=>'<input type="hidden" name="'.esc($n,'attr').'" value="'.esc((string)$v,'attr').'">';
$btn=static fn($s)=>'<button class="lh-btn" type="submit">'.esc($s).'</button>';
$link=static fn($p,$s)=>'<a class="lh-btn lh-btn-secondary" href="'.esc(site_url($p),'attr').'">'.esc($s).'</a>';
$img=static fn($a)=>$a?'<img style="max-width:160px;width:100%;height:auto" src="'.esc(!empty($a['private'])?site_url($a['path']):base_url($a['path']),'attr').'" alt="'.esc($a['alt'],'attr').'">':'';
$choice=static function($q,$o)use($img,$e){return $img($o['asset']??null).(($q['mode']==='image'&&$o['asset'])?'<span class="visually-hidden">'.$e($o['text']).'</span>':$e($o['text']));};
?>
