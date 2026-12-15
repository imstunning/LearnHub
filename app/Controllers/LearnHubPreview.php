<?php
namespace App\Controllers;

final class LearnHubPreview extends BaseController
{
    public function index()
    {
        if (ENVIRONMENT !== 'development') throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        helper('url');
        $layout = $this->request->getGet('layout');
        if(!is_string($layout)||!in_array($layout,['public','explorer','admin'],true)) $layout='public';
        // No account access. Read-only catalogue projection; errors not disclosed in UI.
        $worlds=[];$dbState='Database belum terverifikasi.';
        try {
            $db=db_connect();
            if(($db->query('SELECT DATABASE() AS db')->getRowArray()['db']??'')==='learnhub_db'){
                $worlds=$db->table('learning_worlds w')->select('w.name,w.short_description,w.accent_color,a.storage_key,a.alt_text')->join('assets a','a.id=w.asset_id','left')->where('w.publication_status','published')->orderBy('w.display_order')->get()->getResultArray();
                $dbState=count($worlds).' world published dari MySQL.';
            }
        } catch(\Throwable $e) { $dbState='Database/katalog belum tersedia. Jalankan migration dan seed.'; }
        return $this->response->setHeader('Cache-Control','no-store')->setBody(view('dev/learnhub_preview',['layout'=>$layout,'worlds'=>$worlds,'dbState'=>$dbState]));
    }
}
