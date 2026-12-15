<?php
namespace App\Controllers;
use App\Services\{CatalogAdminService,AccountException};
final class CatalogController extends AccountControllerBase
{
    private function s(): CatalogAdminService{return new CatalogAdminService();}
    public function index(){return $this->run(fn()=>$this->page('backend/catalog',['user'=>$this->user(),'resources'=>array_keys(CatalogAdminService::FIELDS)]));}
    public function list(string $t){return $this->run(function()use($t){$p=max(1,min(10000,(int)$this->request->getGet('page')));return $this->page('backend/catalog',['user'=>$this->user(),'resource'=>$t,'rows'=>$this->s()->list($t,$p),'page'=>$p,'resources'=>array_keys(CatalogAdminService::FIELDS)]);});}
    private function form(string $t,?int $id){$s=$this->s();return $this->page('backend/catalog_edit',['user'=>$this->user(),'resource'=>$t,'fields'=>$s->fields($t),'r'=>$id?$s->detail($t,$id):null,'mapping'=>$t==='quizzes'&&$id?$s->rows('quiz_questions',['quiz_id'=>$id],'position'):[]]);}
    public function create(string $t){return $this->run(fn()=>$this->form($t,null));}
    public function edit(string $t,int $id){return $this->run(fn()=>$this->form($t,$id));}
    private function save(string $t,?int $id){$this->onlyFields(['fields','stamp']);$d=$this->post('fields');if(!is_array($d))throw new AccountException('Input tidak valid.');$id=$this->s()->save($this->user(),$t,$id,$d,$this->post('stamp'));return $this->go('admin/catalog/'.$t.'/'.$id,'Konten disimpan.');}
    public function store(string $t){return $this->run(fn()=>$this->save($t,null));}
    public function update(string $t,int $id){return $this->run(fn()=>$this->save($t,$id));}
    public function remove(string $t,int $id){return $this->run(function()use($t,$id){$this->onlyFields(['confirm']);$this->s()->remove($this->user(),$t,$id,(string)$this->post('confirm'));return $this->go('admin/catalog/'.$t,'Perubahan disimpan.');});}
    public function mapping(int $id){return $this->run(function()use($id){$this->onlyFields(['ids']);$raw=trim((string)$this->post('ids'));if($raw!==''&&!preg_match('/^\d+(?:\s*,\s*\d+)*$/D',$raw))throw new AccountException('Gunakan ID numerik dipisah koma.');$this->s()->quizMap($this->user(),$id,$raw===''?[]:array_map('intval',explode(',',$raw)));return $this->go('admin/catalog/quizzes/'.$id,'Mapping tersimpan.');});}
    public function reports(){return $this->run(function(){ $db=db_connect();$data=$db->query("SELECT w.display_title,(SELECT COUNT(*) FROM enrollments e WHERE e.world_id=w.id) AS enrolled,(SELECT COUNT(*) FROM learning_progress p JOIN materials m ON m.id=p.material_id JOIN modules mo ON mo.id=m.module_id WHERE mo.world_id=w.id) AS completions,(SELECT COUNT(*) FROM quiz_attempts a JOIN quizzes q ON q.id=a.quiz_id WHERE q.world_id=w.id AND a.status='submitted') AS quiz_submitted,(SELECT AVG(a.score) FROM quiz_attempts a JOIN quizzes q ON q.id=a.quiz_id WHERE q.world_id=w.id AND a.status='submitted') AS quiz_avg,(SELECT COUNT(*) FROM submissions s JOIN assignments a ON a.id=s.assignment_id WHERE a.world_id=w.id) AS submissions,(SELECT AVG(r.score) FROM submissions s JOIN assignments a ON a.id=s.assignment_id JOIN submission_revisions r ON r.id=s.active_grade_id WHERE a.world_id=w.id AND s.status='graded') AS assignment_avg FROM learning_worlds w ORDER BY w.display_order")->getResultArray();return $this->page('backend/reports',['user'=>$this->user(),'data'=>$data]);});}
}
