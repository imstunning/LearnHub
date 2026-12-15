<?php
namespace App\Controllers;
use App\Services\{AuthService,AccountService,AccountException};

abstract class AccountControllerBase extends BaseController
{
    protected function auth(): AuthService{return new AuthService();}
    protected function accounts(): AccountService{return new AccountService();}
    protected function user(): array
    {
        $u=$this->auth()->current();if(!$u)throw new AccountException('Silakan login kembali.',401);return $u;
    }
    protected function post(string $key): mixed{return $this->request->getPost($key);}
    protected function go(string $path,?string $message=null)
    {
        if($message!==null)session()->setFlashdata('success',$message);
        return redirect()->to(site_url($path),303)->setHeader('Cache-Control','no-store');
    }
    protected function page(string $view,array $data=[],int $status=200)
    {
        helper(['url','form']);
        return $this->response->setStatusCode($status)->setHeader('Cache-Control','no-store, private')->setHeader('Referrer-Policy','no-referrer')->setBody(view($view,$data));
    }
    protected function run(callable $fn)
    {
        try{return $fn();}catch(AccountException $e){
            if(str_contains(strtolower($this->request->getHeaderLine('Accept')),'application/json'))return $this->response->setHeader('Cache-Control','no-store')->setStatusCode($e->status)->setJSON(['error'=>$e->getMessage()]);
            return $this->page('account/error',['message'=>$e->getMessage()],$e->status);
        }catch(\Throwable $e){
            log_message('error','LearnHub account action failed (details redacted).');
            return $this->page('account/error',['message'=>'Layanan akun belum dapat memproses permintaan. Coba lagi atau hubungi admin.'],500);
        }
    }
    protected function onlyFields(array $fields): void
    {
        helper('form');
        $allowed=array_merge($fields,[csrf_token()]);
        if(array_diff(array_keys($this->request->getPost()),$allowed))throw new AccountException('Field request tidak diizinkan.');
    }
}
