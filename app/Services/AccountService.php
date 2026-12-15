<?php
namespace App\Services;

use CodeIgniter\Database\BaseConnection;

final class AccountService
{
    private BaseConnection $db;
    public function __construct(?BaseConnection $db=null){$this->db=$db??db_connect();}
    private function atomic(callable $fn): mixed
    {
        if(!$this->db->transBegin())throw new \RuntimeException('Transaction unavailable');
        try {
            $result=$fn();
            if(!$this->db->transStatus()||!$this->db->transCommit())throw new \RuntimeException('Transaction failed');
            return $result;
        }catch(\Throwable $e){$this->db->transRollback();throw $e;}
    }
    private function lock(int $id): array
    {
        $u=$this->db->query('SELECT u.*,r.code AS role FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=? FOR UPDATE',[$id])->getRowArray();
        if(!$u)throw new AccountException('Akun tidak ditemukan.',404);
        return $u;
    }
    private function actor(array $actor,?string $role=null,bool $allowFirst=false): array
    {
        $u=$this->lock((int)$actor['id']);
        if($u['status']!=='active'||(int)$u['session_version']!==(int)$actor['session_version']||($role!==null&&$u['role']!==$role)||(!$allowFirst&&(int)$u['must_change_password']))throw new AccountException('Akses tidak diizinkan. Silakan login kembali.',403);
        return $u;
    }
    private function explorer(int $id): array
    {
        $u=$this->lock($id);
        if($u['role']!=='explorer')throw new AccountException('Akun tidak ditemukan.',404);
        return $u;
    }
    private function write(int $id,array $values): void
    {
        $values['updated_at']=(new \DateTimeImmutable('now',new \DateTimeZone('UTC')))->format('Y-m-d H:i:s.u');
        try{$ok=$this->db->table('users')->where('id',$id)->update($values);}
        catch(\Throwable $e){if((int)$e->getCode()===1062)throw new AccountException('Username sudah digunakan.',409);throw $e;}
        if(!$ok){if((int)($this->db->error()['code']??0)===1062)throw new AccountException('Username sudah digunakan.',409);throw new \RuntimeException('Update failed');}
    }
    private function uniqueName(string $name,?int $except=null): void
    {
        $b=$this->db->table('users')->where('username',$name);if($except!==null)$b->where('id !=',$except);
        if($b->countAllResults())throw new AccountException('Username sudah digunakan.',409);
    }
    public function create(array $actor,mixed $name,mixed $nickname,mixed $verified): array
    {
        AccountRules::confirmation($verified);$name=AccountRules::username($name);$nickname=AccountRules::nickname($nickname);
        return $this->atomic(function()use($actor,$name,$nickname){
            $this->actor($actor,'admin');$this->uniqueName($name);
            $role=$this->db->table('roles')->where('code','explorer')->get()->getRowArray();
            if(!$role)throw new \RuntimeException('Role missing');
            $password=AccountRules::temporary();
            try{$ok=$this->db->table('users')->insert(['role_id'=>$role['id'],'username'=>$name,'nickname'=>$nickname,'password_hash'=>password_hash($password,PASSWORD_DEFAULT),'status'=>'active','must_change_password'=>1,'session_version'=>1]);}
            catch(\Throwable $e){if((int)$e->getCode()===1062)throw new AccountException('Username sudah digunakan.',409);throw $e;}
            if(!$ok){if((int)($this->db->error()['code']??0)===1062)throw new AccountException('Username sudah digunakan.',409);throw new \RuntimeException('Insert failed');}
            return ['id'=>(int)$this->db->insertID(),'username'=>$name,'temporary'=>$password];
        });
    }
    public function edit(array $actor,int $id,mixed $name,mixed $nickname,mixed $updated): void
    {
        $name=AccountRules::username($name);$nickname=AccountRules::nickname($nickname);
        $this->atomic(function()use($actor,$id,$name,$nickname,$updated){
            $this->actor($actor,'admin');$u=$this->explorer($id);
            if($u['status']==='deleting'||$updated!==$u['updated_at'])throw new AccountException('Data berubah atau sedang dihapus. Muat ulang halaman.',409);
            $this->uniqueName($name,$id);$this->write($id,['username'=>$name,'nickname'=>$nickname]);
        });
    }
    public function profile(array $actor,mixed $nickname): void
    {
        $nickname=AccountRules::nickname($nickname);
        $this->atomic(function()use($actor,$nickname){$u=$this->actor($actor,'explorer');$this->write((int)$u['id'],['nickname'=>$nickname]);});
    }
    public function changePassword(array $actor,mixed $old,mixed $new,mixed $confirm): void
    {
        $new=AccountRules::password($new);
        if($new!==$confirm)throw new AccountException('Konfirmasi password tidak sama.');
        $this->atomic(function()use($actor,$old,$new){
            $u=$this->actor($actor,null,true);
            if(!is_string($old)||strlen($old)>72||str_contains($old,"\0")||!password_verify($old,$u['password_hash']))throw new AccountException('Password saat ini tidak benar.');
            if(password_verify($new,$u['password_hash']))throw new AccountException('Gunakan password yang berbeda dari password lama.');
            $this->write((int)$u['id'],['password_hash'=>password_hash($new,PASSWORD_DEFAULT),'must_change_password'=>0,'session_version'=>(int)$u['session_version']+1]);
        });
    }
    public function transition(array $actor,int $id,string $action,mixed $verified,mixed $confirmed,mixed $version): ?array
    {
        AccountRules::confirmation($verified);AccountRules::confirmation($confirmed);
        return $this->atomic(function()use($actor,$id,$action,$version){
            $this->actor($actor,'admin');$u=$this->explorer($id);
            if((string)$u['session_version']!==$version)throw new AccountException('Status akun sudah berubah. Muat ulang halaman.',409);
            $v=['session_version'=>(int)$u['session_version']+1];$secret=null;
            if($action==='deactivate'&&$u['status']==='active')$v['status']='inactive';
            elseif(($action==='reset'&&$u['status']==='active')||($action==='reactivate'&&$u['status']==='inactive')){
                $secret=AccountRules::temporary();$v+=['status'=>'active','must_change_password'=>1,'password_hash'=>password_hash($secret,PASSWORD_DEFAULT)];
            }else throw new AccountException('Perubahan status tidak diizinkan.',409);
            $this->write($id,$v);
            return $secret===null?null:['id'=>$id,'username'=>$u['username'],'temporary'=>$secret];
        });
    }
    public function delete(array $actor,int $id,mixed $verified,mixed $confirmed,mixed $version): void
    {
        AccountRules::confirmation($verified);AccountRules::confirmation($confirmed);
        // Mark first, so retry is safe and old sessions cannot be used.
        $this->atomic(function()use($actor,$id,$version){
            $this->actor($actor,'admin');$u=$this->explorer($id);
            if((string)$u['session_version']!==$version)throw new AccountException('Status akun sudah berubah. Muat ulang halaman.',409);
            if($u['status']!=='deleting')$this->write($id,['status'=>'deleting','session_version'=>(int)$u['session_version']+1]);
        });
        // Lock again, serialize retries and verify actor still authorized. Files can be removed before DB commit;
        // on DB error row remains deleting and retries tolerate absent files.
        $this->atomic(function()use($actor,$id){
            $this->actor($actor,'admin');$u=$this->explorer($id);
            if($u['status']!=='deleting')throw new AccountException('Status penghapusan tidak valid.',409);
            $files=$this->db->table('submission_revisions r')->select('r.file_key')->join('submissions s','s.id=r.submission_id')->where('s.user_id',$id)->where('r.file_key IS NOT NULL',null,false)->get()->getResultArray();
            foreach($files as $file)$this->removePrivateFile($file['file_key']);
            $subs=$this->db->table('submissions')->select('id')->where('user_id',$id)->get()->getResultArray();
            foreach($subs as $sub){
                $sid=$sub['id'];$this->db->table('submissions')->where('id',$sid)->update(['active_revision_id'=>null,'active_grade_id'=>null]);
                $this->db->table('submission_revisions')->where('submission_id',$sid)->update(['answer_revision_id'=>null]);
                $this->db->table('submission_revisions')->where('submission_id',$sid)->delete();
            }
            $this->db->table('submissions')->where('user_id',$id)->delete();
            $attempts=$this->db->table('quiz_attempts')->select('id')->where('user_id',$id)->get()->getResultArray();
            foreach($attempts as $attempt)$this->db->table('quiz_answers')->where('attempt_id',$attempt['id'])->delete();
            foreach(['quiz_attempts','challenge_attempts','interest_events','learning_progress','enrollments'] as $table)$this->db->table($table)->where('user_id',$id)->delete();
            $this->db->table('users')->where('id',$id)->delete();
        });
    }
    private function removePrivateFile(string $key): void
    {
        // Contract for later upload step: relative paths inside writable/uploads/private; opaque components only.
        if(!preg_match('~^[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*(?:\.[A-Za-z0-9]+)?$~D',$key))throw new AccountException('Pembersihan file perlu diperiksa. Akun tetap terkunci untuk retry.',409);
        $root=WRITEPATH.'uploads/private';
        $path=rtrim(WRITEPATH,DIRECTORY_SEPARATOR);
        foreach(array_merge(['uploads','private'],explode('/',$key)) as $part){
            if(!is_dir($path)||!is_readable($path)||!is_executable($path))throw new AccountException('Lokasi private tidak dapat dibaca. Akun tetap terkunci.',409);
            $path.='/'.$part;
            if(is_link($path))throw new AccountException('Lokasi private tidak valid. Akun tetap terkunci.',409);
            if(!file_exists($path))return;
        }
        if(!file_exists($path))return;
        $real=realpath($path);$base=realpath($root);
        if(!$real||!$base||!str_starts_with($real,$base.DIRECTORY_SEPARATOR)||!is_file($real)||!@unlink($real))throw new AccountException('File belum dapat dihapus. Akun tetap terkunci untuk retry.',409);
    }
}
