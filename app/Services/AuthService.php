<?php
namespace App\Services;
use App\Models\AccountModel;

final class AuthService
{
    // Valid bcrypt dummy hash; not a user credential. Equalizes verification for missing users.
    private const DUMMY = '$2y$12$ooSzGrz/C37hOwSKKKl5tOaHfxZnb5Y.5HakpkH9BltltweYH3a/G';
    public function current(): ?array
    {
        $s=session()->get('lh_auth');
        if(!is_array($s)||!isset($s['id'],$s['version']))return null;
        $u=(new AccountModel())->findAccount((int)$s['id']);
        if(!$u||$u['status']!=='active'||(int)$u['session_version']!==(int)$s['version']||!in_array($u['role'],['admin','explorer'],true)){
            session()->remove('lh_auth');session()->regenerate(true);return null;
        }
        return $u;
    }
    public function destination(array $u): string
    {
        if((int)$u['must_change_password']===1)return 'password/change';
        if($u['role']==='admin')return 'admin';
        return $u['onboarded_at']?'explorer':'explorer/onboarding';
    }
    public function login(mixed $name,mixed $password,string $ip): array
    {
        $name=is_string($name)&&strlen($name)<=100?strtolower(trim($name)):'';
        // Per-IP and per-IP/account limits; hashed keys contain no raw identity.
        if(service('cache') instanceof \CodeIgniter\Cache\Handlers\DummyHandler)throw new AccountException('Layanan login sementara tidak tersedia.',503);
        $throttler=service('throttler');
        $ipOk=$throttler->check('lh_ip_'.hash('sha256',$ip),30,900);
        $pairOk=$throttler->check('lh_pair_'.hash('sha256',$ip.'|'.$name),5,900);
        if(!$ipOk||!$pairOk)throw new AccountException('Terlalu banyak percobaan. Coba lagi nanti.',429);
        $valid=preg_match('/^[a-z0-9_]{3,40}$/D',$name)&&is_string($password)&&strlen($password)<=72&&!str_contains($password,"\0")&&$password!=='';
        $u=$valid?(new AccountModel())->byUsername($name):null;
        $verified=password_verify($valid?$password:'invalid',$u['password_hash']??self::DUMMY);
        if(!$valid||!$u||!$verified||$u['status']!=='active'||!in_array($u['role'],['admin','explorer'],true))throw new AccountException('Username atau password tidak valid.',401);
        session()->regenerate(true);
        session()->set('lh_auth',['id'=>(int)$u['id'],'version'=>(int)$u['session_version']]);
        return $u;
    }
    public function logout(): void {session()->destroy();}
}
