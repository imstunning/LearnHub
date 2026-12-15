<?php
namespace App\Services;

/** Shared DB access; all mutations recheck the authenticated actor under a row lock. */
class BackendStore
{
    protected $db;
    public function __construct(){ $this->db=db_connect(); }
    public static function decode(string $json): array { $v=json_decode($json,true,512,JSON_THROW_ON_ERROR); if(!is_array($v))throw new AccountException('Data konten tidak valid.',409);return $v; }
    public static function encode(array $v): string{return json_encode($v,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE);}
    public static function key(): string { $h=bin2hex(random_bytes(16));return substr($h,0,8).'-'.substr($h,8,4).'-'.substr($h,12,4).'-'.substr($h,16,4).'-'.substr($h,20,12); }
    public function rows(string $table,array $where=[],string $sort='id'): array{return ($where?$this->db->table($table)->where($where):$this->db->table($table))->orderBy($sort)->get()->getResultArray();}
    public function row(string $table,array $where): array { $r=$this->db->table($table)->where($where)->get()->getRowArray(); if(!$r)throw new AccountException('Data tidak tersedia.',404);return $r; }
    protected function insert(string $t,array $d): int{if(!$this->db->table($t)->insert($d))throw new \RuntimeException('Insert failed');return (int)$this->db->insertID();}
    protected function update(string $t,array $w,array $d): void{if(!$this->db->table($t)->where($w)->update($d))throw new \RuntimeException('Update failed');}
    protected function delete(string $t,array $w): void{if(!$this->db->table($t)->where($w)->delete())throw new \RuntimeException('Delete failed');}
    protected function atomic(array $actor,string $role,callable $fn){
        if(!$this->db->transException(true)->transBegin())throw new \RuntimeException('Transaction unavailable');
        try{$u=$this->db->query('SELECT u.id,u.status,u.session_version,u.must_change_password,r.code AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=? FOR UPDATE',[$actor['id']])->getRowArray();
            if(!$u||$u['status']!=='active'||$u['role']!==$role||(int)$u['must_change_password']||(int)$u['session_version']!==(int)$actor['session_version'])throw new AccountException('Sesi tidak berlaku.',403);
            $v=$fn();if(!$this->db->transStatus()||!$this->db->transCommit())throw new \RuntimeException('Transaction failed');return $v;
        }catch(\Throwable $e){$this->db->transRollback();throw $e;}
    }
    public function world(int $id): array{return $this->row('learning_worlds',['id'=>$id,'publication_status'=>'published']);}
    public function material(int $id): array{
        $r=$this->db->table('materials m')->select('m.*,mo.world_id')->join('modules mo','mo.id=m.module_id')->join('learning_worlds w','w.id=mo.world_id')->where(['m.id'=>$id,'m.publication_status'=>'published','mo.publication_status'=>'published','w.publication_status'=>'published'])->get()->getRowArray();if(!$r)throw new AccountException('Materi tidak tersedia.',404);return $r;
    }
    public function materials(int $world): array{return $this->db->table('materials m')->select('m.*,mo.world_id')->join('modules mo','mo.id=m.module_id')->join('learning_worlds w','w.id=mo.world_id')->where(['w.id'=>$world,'m.publication_status'=>'published','mo.publication_status'=>'published','w.publication_status'=>'published'])->orderBy('mo.display_order')->orderBy('m.display_order')->get()->getResultArray();}
    public function enrolled(int $uid,int $world): array{return $this->row('enrollments',['user_id'=>$uid,'world_id'=>$world]);}
    public function asset(?int $id): ?array{if(!$id)return null;$r=$this->db->table('assets')->where(['id'=>$id,'readiness'=>'ready','publication_status'=>'published'])->get()->getRowArray();if($r&&preg_match('~^catalog/[a-f0-9]{48}\.(png|jpg)$~D',$r['storage_key']??'')&&is_file(WRITEPATH.'uploads/'.$r['storage_key']))return ['path'=>'explorer/assets/'.$r['id'],'private'=>true,'alt'=>$r['alt_text']];if(!$r||!preg_match('~^assets/[a-zA-Z0-9_./-]+$~D',$r['storage_key'])||str_contains($r['storage_key'],'..')||!is_file(FCPATH.$r['storage_key']))return null;return ['path'=>$r['storage_key'],'alt'=>$r['alt_text']];}
    public function assetByContent(?string $id): ?array{if(!$id)return null;$r=$this->db->table('assets')->select('id')->where('content_id',$id)->get()->getRowArray();return $r?$this->asset((int)$r['id']):null;}
    public function question(int $id): array{$q=$this->row('questions',['id'=>$id,'publication_status'=>'published']);$o=$this->rows('question_options',['question_id'=>$id],'display_order');if(count($o)<2||count(array_filter($o,fn($x)=>(int)$x['is_correct']===1))!==1)throw new AccountException('Soal belum valid.',409);$q['options']=$o;return $q;}
    public function safeQuestion(array $q): array{return ['id'=>$q['id'],'text'=>$q['text'],'mode'=>$q['visual_mode'],'asset'=>$this->asset((int)$q['prompt_asset_id']),'options'=>array_map(fn($o)=>['id'=>$o['id'],'text'=>$o['text'],'asset'=>$this->asset((int)$o['asset_id'])],$q['options'])];}
}
