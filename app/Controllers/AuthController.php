<?php
namespace App\Controllers;
use App\Services\AccountException;

final class AuthController extends AccountControllerBase
{
    public function form(){return $this->page('auth/login');}
    public function login()
    {
        return $this->run(function(){
            $this->onlyFields(['username','password']);
            try{$u=$this->auth()->login($this->post('username'),$this->post('password'),$this->request->getIPAddress());}
            catch(AccountException $e){return $this->page('auth/login',['error'=>$e->getMessage()],$e->status);}
            return $this->go($this->auth()->destination($u));
        });
    }
    public function logout(){return $this->run(function(){$this->auth()->logout();return $this->go('login');});}
    public function adminProfile(){return $this->run(fn()=>$this->page('account/profile',['user'=>$this->user()]));}
    private function passwordPage(array $u,?string $error=null,int $status=200)
    {
        $data=['user'=>$u];if($error!==null)$data['passwordError']=$error;
        return $this->page((int)$u['must_change_password']?'auth/password':'account/profile',$data,$status);
    }
    public function passwordForm(){return $this->run(function(){
        $u=$this->user();if((int)$u['must_change_password'])return $this->passwordPage($u);
        return redirect()->to(site_url($u['role']==='admin'?'admin/profile':'explorer/profile').'#password',303)->setHeader('Cache-Control','no-store');
    });}
    public function changePassword()
    {
        return $this->run(function(){
            $this->onlyFields(['current_password','new_password','confirmation']);$u=$this->user();
            try{$this->accounts()->changePassword($u,$this->post('current_password'),$this->post('new_password'),$this->post('confirmation'));}
            catch(AccountException $e){return $this->passwordPage($u,$e->getMessage(),$e->status);}
            $this->auth()->logout();return $this->go('login?changed=1');
        });
    }
}
