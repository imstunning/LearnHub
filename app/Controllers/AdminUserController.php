<?php
namespace App\Controllers;
use App\Models\AccountModel;
use App\Services\AccountException;

final class AdminUserController extends AccountControllerBase
{
    public function dashboard(){return $this->run(function(){
        $u=$this->user();$db=db_connect();
        $stats=[
            'Explorer aktif'=>$db->table('users u')->join('roles r','r.id=u.role_id')->where(['r.code'=>'explorer','u.status'=>'active'])->countAllResults(),
            'World terbit'=>$db->table('learning_worlds')->where('publication_status','published')->countAllResults(),
            'Materi terbit'=>$db->table('materials')->where('publication_status','published')->countAllResults(),
            'Tugas terkumpul'=>$db->table('submissions')->countAllResults(),
        ];
        return $this->page('account/shell',['user'=>$u,'area'=>'Admin','stats'=>$stats]);
    });}
    public function index(){return $this->run(function(){
        $q=$this->request->getGet('q');$q=is_string($q)?mb_substr(trim($q),0,80):'';
        $status=$this->request->getGet('status');$status=is_string($status)&&in_array($status,['active','inactive','deleting'],true)?$status:'';
        $page=$this->request->getGet('page');$page=is_string($page)&&ctype_digit($page)?min(100000,(int)$page):1;
        return $this->page('account/list',['user'=>$this->user()]+(new AccountModel())->listing($q,$status,$page));
    });}
    public function create(){return $this->run(fn()=>$this->page('account/edit',['user'=>$this->user(),'target'=>null]));}
    public function store(){return $this->run(function(){
        $this->onlyFields(['username','nickname','guardian_verified']);$u=$this->user();
        $secret=$this->accounts()->create($u,$this->post('username'),$this->post('nickname'),$this->post('guardian_verified'));
        return $this->page('account/secret',['user'=>$u,'secret'=>$secret],201);
    });}
    public function show(string $id){return $this->run(function()use($id){
        $target=(new AccountModel())->findAccount((int)$id);
        if(!$target||$target['role']!=='explorer')throw new AccountException('Akun tidak ditemukan.',404);
        unset($target['password_hash']);return $this->page('account/edit',['user'=>$this->user(),'target'=>$target]);
    });}
    public function update(string $id){return $this->run(function()use($id){
        $this->onlyFields(['username','nickname','updated_at']);$this->accounts()->edit($this->user(),(int)$id,$this->post('username'),$this->post('nickname'),$this->post('updated_at'));return $this->go('admin/users/'.$id,'Akun diperbarui.');
    });}
    public function reset(string $id){return $this->transition($id,'reset');}
    public function deactivate(string $id){return $this->transition($id,'deactivate');}
    public function reactivate(string $id){return $this->transition($id,'reactivate');}
    private function transition(string $id,string $action){return $this->run(function()use($id,$action){
        $this->onlyFields(['guardian_verified','confirmed','session_version']);$u=$this->user();
        $secret=$this->accounts()->transition($u,(int)$id,$action,$this->post('guardian_verified'),$this->post('confirmed'),$this->post('session_version'));
        return $secret?$this->page('account/secret',['user'=>$u,'secret'=>$secret]):$this->go('admin/users/'.$id,'Status akun diperbarui.');
    });}
    public function delete(string $id){return $this->run(function()use($id){
        $this->onlyFields(['guardian_verified','confirmed','session_version','confirm_username']);
        $target=(new AccountModel())->findAccount((int)$id);
        if(!$target||$target['role']!=='explorer')throw new AccountException('Akun tidak ditemukan.',404);
        if($this->post('confirm_username')!==$target['username'])throw new AccountException('Ketik username untuk mengonfirmasi penghapusan.');
        $this->accounts()->delete($this->user(),(int)$id,$this->post('guardian_verified'),$this->post('confirmed'),$this->post('session_version'));return $this->go('admin/users','Akun dan data terkait telah dihapus.');
    });}
}
