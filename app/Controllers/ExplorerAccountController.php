<?php
namespace App\Controllers;
final class ExplorerAccountController extends AccountControllerBase
{
    public function dashboard(){return $this->run(fn()=>$this->page('account/shell',['user'=>$this->user(),'area'=>'Explorer']));}
    public function onboarding(){return $this->dashboard();} // authenticated destination only; no fake onboarding write
    public function profile(){return $this->run(fn()=>$this->page('account/profile',['user'=>$this->user()]));}
    public function updateProfile(){return $this->run(function(){$this->onlyFields(['nickname']);$this->accounts()->profile($this->user(),$this->post('nickname'));return $this->go('explorer/profile','Nickname diperbarui.');});}
}
