<?php
use App\Models\AccountModel;
use App\Services\{AccountRules,AccountService,AccountException,AuthService};
use CodeIgniter\Test\CIUnitTestCase;

/** Opt-in isolated MySQL test. Never truncates or refreshes any database. */
final class AccountLifecycleTest extends CIUnitTestCase
{
    public function testAUTH06LifecycleAndRevocation(): void
    {
        if(getenv('LEARNHUB_TEST_DB')!=='1')$this->markTestSkipped('Requires isolated seeded learnhub_test.');
        $this->assertSame('testing',ENVIRONMENT);
        $db=db_connect('tests');$this->assertSame('learnhub_test',$db->query('SELECT DATABASE() AS db')->getRowArray()['db']);
        $this->assertSame('learnhub_test',db_connect()->query('SELECT DATABASE() AS db')->getRowArray()['db']);
        $adminRole=$db->table('roles')->where('code','admin')->get()->getRowArray();$this->assertNotEmpty($adminRole);
        $suffix=bin2hex(random_bytes(5));$ids=[];
        try{
            $db->table('users')->insert(['role_id'=>$adminRole['id'],'username'=>'qa_admin_'.$suffix,'nickname'=>'QA Admin','password_hash'=>password_hash(AccountRules::temporary(),PASSWORD_DEFAULT),'status'=>'active','must_change_password'=>0,'session_version'=>1]);$adminId=(int)$db->insertID();$ids[]=$adminId;
            $model=new AccountModel($db);$admin=$model->findAccount($adminId);$service=new AccountService($db);
            $created=$service->create($admin,'qa_explorer_'.$suffix,'QA Explorer','1');$id=$created['id'];$ids[]=$id;$u=$model->findAccount($id);
            $this->assertSame('explorer',$u['role']);$this->assertSame(1,(int)$u['must_change_password']);$this->assertNotSame($created['temporary'],$u['password_hash']);$this->assertTrue(password_verify($created['temporary'],$u['password_hash']));
            $this->assertSame('password/change',(new AuthService())->destination($u));
            try{$service->create($admin,$u['username'],'Duplicate','1');$this->fail('Duplicate accepted');}catch(AccountException $e){$this->assertSame(409,$e->status);}
            $new=AccountRules::temporary();$service->changePassword($u,$created['temporary'],$new,$new);$changed=$model->findAccount($id);
            $this->assertFalse(password_verify($created['temporary'],$changed['password_hash']));$this->assertTrue(password_verify($new,$changed['password_hash']));$this->assertSame(0,(int)$changed['must_change_password']);
            try{$service->profile($u,'Stale');$this->fail('Old session accepted');}catch(AccountException $e){$this->assertSame(403,$e->status);}
            $service->profile($changed,'New nickname');$this->assertSame('New nickname',$model->findAccount($id)['nickname']);
            $reset=$service->transition($admin,$id,'reset','1','1',(string)$changed['session_version']);$u=$model->findAccount($id);$this->assertTrue(password_verify($reset['temporary'],$u['password_hash']));$this->assertSame(1,(int)$u['must_change_password']);
            $service->transition($admin,$id,'deactivate','1','1',(string)$u['session_version']);$u=$model->findAccount($id);$this->assertSame('inactive',$u['status']);
            $reactivated=$service->transition($admin,$id,'reactivate','1','1',(string)$u['session_version']);$u=$model->findAccount($id);$this->assertSame('active',$u['status']);$this->assertTrue(password_verify($reactivated['temporary'],$u['password_hash']));
            try{$service->delete($admin,$adminId,'1','1','1');$this->fail('Admin deletion accepted');}catch(AccountException $e){$this->assertSame(404,$e->status);}
            $service->delete($admin,$id,'1','1',(string)$u['session_version']);$this->assertNull($model->findAccount($id));
        } finally {foreach(array_reverse($ids) as $id)$db->table('users')->where('id',$id)->delete();}
    }
}
