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
    public function passwordForm(){return $this->run(fn()=>$this->page('auth/password',['user'=>$this->user()]));}
    public function changePassword()
    {
        return $this->run(function(){
            $this->onlyFields(['current_password','new_password','confirmation']);$u=$this->user();
            try{$this->accounts()->changePassword($u,$this->post('current_password'),$this->post('new_password'),$this->post('confirmation'));}
            catch(AccountException $e){return $this->page('auth/password',['user'=>$u,'error'=>$e->getMessage()],$e->status);}
            $this->auth()->logout();return $this->go('login?changed=1');
        });
    }
}
