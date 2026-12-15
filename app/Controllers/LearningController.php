<?php
namespace App\Controllers;
use App\Services\{LearningService,BackendStore,AccountException};
final class LearningController extends AccountControllerBase
{
    private function s(): LearningService{return new LearningService();}
    public function hub(){return $this->run(fn()=>$this->page('backend/hub',\App\Services\LearningPageData::forUser($this->user())));}
    public function onboarding(){return $this->run(function(){$this->onlyFields([]);$this->s()->onboarding($this->user());return $this->go('explorer/learn','Ayo eksplorasi!');});}
    public function skip(){return $this->run(function(){$this->onlyFields([]);$this->s()->onboarding($this->user(),true);return $this->go('explorer/learn');});}
    public function enroll(int $id){return $this->run(function()use($id){$this->onlyFields([]);$this->s()->enroll($this->user(),$id);return $this->go('explorer/learn','World siap dijelajahi.');});}
    public function open(int $id){return $this->run(function()use($id){$this->onlyFields([]);$this->s()->open($this->user(),$id);return $this->go('explorer/lesson/'.$id.'/1');});}
    public function lesson(int $id,int $stage){return $this->run(function()use($id,$stage){if($stage<1||$stage>7)throw new AccountException('Tahap tidak ditemukan.',404);$u=$this->user();$s=$this->s();$m=$s->lesson($u,$id);$st=$m['stages'][$stage-1]??null;if(!$st)throw new AccountException('Tahap tidak tersedia.',404);$d=['user'=>$u,'m'=>$m,'stage'=>$stage,'st'=>$st,'stageAsset'=>$s->assetByContent($st['asset_id']??null),'cards'=>[],'matches'=>[],'questions'=>[]];if($stage===4){foreach($s->rows('flashcards',['material_id'=>$id,'publication_status'=>'published'],'display_order') as $c){$c['asset']=$s->asset((int)$c['asset_id']);$d['cards'][]=$c;}foreach($s->rows('challenges',['material_id'=>$id,'type'=>'matching','publication_status'=>'published'],'display_order') as $c){$p=BackendStore::decode($c['payload_json']);$right=$p['right_items'];shuffle($right);$d['matches'][]=['id'=>$c['id'],'version'=>$c['version'],'name'=>$c['name'],'instructions'=>$c['instructions'],'left'=>$p['left_items'],'right'=>$right];}}if($stage===5)foreach($s->rows('questions',['material_id'=>$id,'publication_status'=>'published'],'display_order') as $q)if(in_array($q['usage'],['practice','both'],true))$d['questions'][]=$s->safeQuestion($s->question((int)$q['id']));if($stage===4)$d['matchResult']=session()->getFlashdata('lh_matching_'.$u['id'].'_'.$id);if($stage===5)$d['practiceResult']=session()->getFlashdata('lh_practice_'.$u['id'].'_'.$id);if($stage===7)session()->set('lh_completion_'.$u['id'].'_'.$id,(int)$m['version']);return $this->page('backend/lesson',$d);});}
    public function complete(int $id){return $this->run(function()use($id){$this->onlyFields([]);$u=$this->user();$m=$this->s()->lesson($u,$id);if(session()->get('lh_completion_'.$u['id'].'_'.$id)!==(int)$m['version'])throw new AccountException('Buka Adventure Complete terlebih dahulu.',409);$this->s()->complete($u,$id);return $this->go('explorer/learn','Adventure selesai!');});}
    public function practice(int $id){return $this->run(function()use($id){
        $this->onlyFields(['question','option','answers']);$u=$this->user();$s=$this->s();$s->lesson($u,$id);
        $answers=$this->post('answers');$legacy=$answers===null;
        if($legacy){$qid=$this->post('question');if(!is_scalar($qid)||!ctype_digit((string)$qid)||(int)$qid<1)throw new AccountException('Soal tidak valid.');$answers=[(int)$qid=>$this->post('option')];}
        elseif($this->post('question')!==null||$this->post('option')!==null)throw new AccountException('Format jawaban tidak valid.');
        if(!is_array($answers)||!$answers)throw new AccountException('Pilih jawaban dahulu.');
        $expected=[];foreach($s->rows('questions',['material_id'=>$id,'publication_status'=>'published'],'display_order') as $q)if(in_array($q['usage'],['practice','both'],true))$expected[]=(int)$q['id'];
        $received=[];foreach($answers as $qid=>$option){if(!ctype_digit((string)$qid)|| (int)$qid<1 || !is_scalar($option)||!ctype_digit((string)$option)||(int)$option<1)throw new AccountException('Pilihan tidak valid.');$received[]=(int)$qid;}
        if(count(array_unique($received))!==count($received)||array_diff($received,$expected)||(!$legacy&&(count($received)!==count($expected)||array_diff($expected,$received))))throw new AccountException('Jawab seluruh pertanyaan yang tersedia. Muat ulang jika materi berubah.');
        $results=[];$correct=0;foreach($answers as $qid=>$option){$r=$s->practice($u,$id,(int)$qid,(int)$option);$results[(int)$qid]=['option'=>(int)$option,'correct'=>$r['correct'],'explanation'=>$r['explanation']];$correct+=(int)$r['correct'];}
        session()->setFlashdata('lh_practice_'.$u['id'].'_'.$id,['correct'=>$correct,'total'=>count($results),'items'=>$results,'partial'=>$legacy&&count($expected)>1]);
        return redirect()->to(site_url('explorer/lesson/'.$id.'/5').'#quick-check-result',303)->setHeader('Cache-Control','no-store');
    });}
    public function matching(int $id){return $this->run(function()use($id){
        $this->onlyFields(['challenge','version','pairs']);$u=$this->user();$pairs=$this->post('pairs');if(!is_array($pairs))throw new AccountException('Pasangan tidak valid.');
        $cid=(int)$this->post('challenge');$version=(int)$this->post('version');$r=$this->s()->matching($u,$id,$cid,$version,$pairs);
        session()->setFlashdata('lh_matching_'.$u['id'].'_'.$id,['challenge'=>$cid,'version'=>$version,'pairs'=>$pairs,'correct'=>$r['correct'],'total'=>$r['total']]);
        return redirect()->to(site_url('explorer/lesson/'.$id.'/4').'#match-result-'.$cid,303)->setHeader('Cache-Control','no-store');
    });}
    public function discovery(){return $this->run(fn()=>$this->page('backend/discovery',['user'=>$this->user(),'data'=>$this->s()->discovery($this->user())]));}
    public function signal(int $id){return $this->run(function()use($id){$this->onlyFields(['material','value','from_lesson']);$mid=$this->post('material');$mid=$mid?(int)$mid:null;$this->s()->signal($this->user(),$id,$mid,(string)$this->post('value'));return $this->go($mid&&$this->post('from_lesson')==='1'?'explorer/lesson/'.$mid.'/7':'explorer/discovery','Pilihan tersimpan.');});}
}
