<?php
namespace App\Controllers;
use App\Services\{AssignmentService,BackendStore,AccountException};
final class AssignmentController extends AccountControllerBase
{
    public function show(int $id){return $this->run(fn()=>$this->page('backend/assignment',['user'=>$this->user(),'d'=>(new AssignmentService())->assignment($this->user(),$id),'key'=>BackendStore::key()]));}
    public function submit(int $id){return $this->run(function()use($id){$this->onlyFields(['text','key','version']);(new AssignmentService())->submit($this->user(),$id,(string)$this->post('text'),$this->request->getFile('file'),(string)$this->post('key'),(int)$this->post('version'));return $this->go('explorer/assignment/'.$id,'Tugas dikirim.');});}
    public function adminList(){return $this->run(function(){ $s=new AssignmentService();return $this->page('backend/submissions',['user'=>$this->user(),'rows'=>$s->rows('submissions',[],'id DESC')]);});}
    public function adminShow(int $id){return $this->run(function()use($id){$s=new AssignmentService();$r=$s->row('submissions',['id'=>$id]);$a=$s->row('assignments',['id'=>$r['assignment_id']]);return $this->page('backend/assignment',['user'=>$this->user(),'d'=>['assignment'=>$a,'submission'=>$r,'revisions'=>$s->rows('submission_revisions',['submission_id'=>$id],'sequence_no')],'key'=>BackendStore::key()]);});}
    public function review(int $id){return $this->run(function()use($id){$this->onlyFields(['action','scores','feedback','reason','key','version']);(new AssignmentService())->review($this->user(),$id,(string)$this->post('action'),(array)$this->post('scores'),(string)$this->post('feedback'),(string)$this->post('reason'),(string)$this->post('key'),(int)$this->post('version'));return $this->go('admin/submissions/'.$id,'Perubahan penilaian disimpan.');});}
    public function download(int $id){return $this->run(function()use($id){$f=(new AssignmentService())->download($this->user(),$id);return $this->response->download($f['path'],null)->setFileName($f['name'])->setHeader('Cache-Control','no-store')->setHeader('X-Content-Type-Options','nosniff');});}
}
