<?php
namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Local setup only. Password passed via process environment, never command args or source. */
final class CreateLearnHubAccount extends BaseCommand
{
    protected $group='LearnHub';
    protected $name='learnhub:account';
    protected $description='Create a local synthetic Explorer or initial Admin; requires LEARNHUB_ACCOUNT_PASSWORD.';
    protected $usage='learnhub:account <admin|explorer> <username> <nickname>';
    public function run(array $params)
    {
        $cloud = ENVIRONMENT === 'production'
            && PHP_SAPI === 'cli'
            && getenv('LEARNHUB_PRODUCTION_INIT') === '1'
            && (bool) getenv('RAILWAY_ENVIRONMENT_ID');
        $target = (string) getenv('LEARNHUB_INIT_DATABASE');
        if ($cloud && ($target === '' || in_array($target, ['learnhub_db', 'learnhub_test'], true))) {
            throw new \RuntimeException('Invalid cloud initialization target.');
        }
        if(!$cloud && ENVIRONMENT!=='development') {CLI::error('Development only.');return 1;}
        [$role,$username,$nickname]=array_pad($params,3,'');
        if ($cloud && $role !== 'admin') {
            CLI::error('Production provisioning is for initial Admin only.');
            return 1;
        }
        $password=getenv('LEARNHUB_ACCOUNT_PASSWORD');
        if(!in_array($role,['admin','explorer'],true)||!preg_match('/^[a-z0-9_]{3,40}$/D',$username)||!is_string($nickname)||trim($nickname)===''||mb_strlen($nickname)>40||!is_string($password)||strlen($password)<12||strlen($password)>72){CLI::error('Check role, lowercase username (3–40), nickname (1–40) and password (12–72 bytes).');return 1;}
        $db=db_connect();
        if(($db->query('SELECT DATABASE() AS db')->getRowArray()['db']??'')!==($cloud?$target:'learnhub_db')){CLI::error('Unexpected database.');return 1;}
        $db->query("SET time_zone = '+00:00'");
        $roleRow=$db->table('roles')->where('code',$role)->get()->getRowArray();
        if(!$roleRow){CLI::error('Run initial seed first.');return 1;}
        if($db->table('users')->where('username',$username)->countAllResults()>0){CLI::error('Username already exists; no account changed.');return 1;}
        try {
            $ok=$db->table('users')->insert(['role_id'=>$roleRow['id'],'username'=>$username,'nickname'=>trim($nickname),'password_hash'=>password_hash($password,PASSWORD_DEFAULT),'status'=>'active','must_change_password'=>1,'session_version'=>1]);
            if(!$ok)throw new \RuntimeException('Insert failed');
            CLI::write('Local account created; first-login password change required.','green');return 0;
        } catch(\Throwable $e){CLI::error('Account creation failed. No password printed.');return 1;}
    }
}
