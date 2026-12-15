<?php
namespace App\Filters;
use App\Services\AuthService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

final class AccountGate implements FilterInterface
{
    public function before(RequestInterface $request,$arguments=null)
    {
        helper('url');
        $mode=$arguments[0]??'required';$auth=new AuthService();
        $json=str_contains(strtolower($request->getHeaderLine('Accept')),'application/json');
        $deny=static function(int $code,string $message)use($json){
            $res=service('response')->setStatusCode($code)->setHeader('Cache-Control','no-store');
            return $json?$res->setJSON(['error'=>$message]):$res->setBody(esc($message));
        };
        $go=static fn(string $path)=>redirect()->to(site_url($path),303)->setHeader('Cache-Control','no-store');
        service('response')->setHeader('Cache-Control','no-store');
        try{$u=$auth->current();}catch(\Throwable $e){log_message('error','Account gate database/session failure.');return $deny(503,'Layanan akun sementara tidak tersedia.');}
        if($mode==='guest')return $u?$go($auth->destination($u)):null;
        if(!$u)return $json?$deny(401,'Silakan login.'): $go('login');
        if(!in_array($mode,['required','admin','explorer'],true))return $deny(403,'Akses tidak diizinkan.');
        if($mode==='required')return null; // password/change and logout only
        if($u['role']!==$mode)return $deny(403,'Akses tidak diizinkan.');
        if((int)$u['must_change_password'])return $json?$deny(403,'Ganti password terlebih dahulu.'):$go('password/change');
        return null;
    }
    public function after(RequestInterface $request,ResponseInterface $response,$arguments=null){$response->setHeader('Cache-Control','no-store');}
}
