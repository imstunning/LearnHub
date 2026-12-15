<?php
namespace App\Controllers;
final class ExplorerAccountController extends AccountControllerBase
{
    public function dashboard(){return $this->run(fn()=>$this->page('frontend/dashboard',\App\Services\LearningPageData::forUser($this->user(),true)));}
    public function progress(){return $this->run(fn()=>$this->page('frontend/progress',\App\Services\LearningPageData::forUser($this->user())));}
    public function onboarding(){return $this->run(fn()=>$this->page('frontend/onboarding',['user'=>$this->user()]));}
    public function profile(){return $this->run(fn()=>$this->page('account/profile',['user'=>$this->user()]));}
    public function updateProfile(){return $this->run(function(){$this->onlyFields(['nickname']);$this->accounts()->profile($this->user(),$this->post('nickname'));return $this->go('explorer/profile','Nickname diperbarui.');});}
}
