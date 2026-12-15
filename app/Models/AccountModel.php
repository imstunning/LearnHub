<?php
namespace App\Models;

use CodeIgniter\Model;

final class AccountModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['username','nickname'];
    public function findAccount(int $id): ?array
    {
        return $this->db->table('users u')->select('u.*, r.code AS role')->join('roles r','r.id=u.role_id')->where('u.id',$id)->get()->getRowArray();
    }
    public function byUsername(string $username): ?array
    {
        return $this->db->table('users u')->select('u.*, r.code AS role')->join('roles r','r.id=u.role_id')->where('u.username',$username)->get()->getRowArray();
    }
    public function listing(string $q,string $status,int $page): array
    {
        $b=$this->db->table('users u')->select('u.id,u.username,u.nickname,u.status,u.must_change_password,u.updated_at,r.code AS role')->join('roles r','r.id=u.role_id')->where('r.code','explorer');
        if($q!=='')$b->groupStart()->like('u.username',$q)->orLike('u.nickname',$q)->groupEnd();
        if(in_array($status,['active','inactive','deleting'],true))$b->where('u.status',$status);
        $total=(int)(clone $b)->countAllResults();
        $page=max(1,min($page,max(1,(int)ceil($total/15))));
        return ['rows'=>$b->orderBy('u.id','DESC')->get(15,($page-1)*15)->getResultArray(),'total'=>$total,'page'=>$page,'q'=>$q,'status'=>$status];
    }
}
