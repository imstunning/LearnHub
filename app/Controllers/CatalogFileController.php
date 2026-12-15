<?php
namespace App\Controllers;
use App\Services\CatalogFileService;
final class CatalogFileController extends AccountControllerBase
{
    public function upload(){return $this->run(function(){$this->onlyFields(['name','alt']);$id=(new CatalogFileService())->uploadAsset($this->user(),$this->request->getFile('file'),(string)$this->post('name'),(string)$this->post('alt'));return $this->go('admin/catalog/assets/'.$id,'Aset draft disimpan.');});}
    public function attach(int $id){return $this->run(function()use($id){$this->onlyFields([]);(new CatalogFileService())->attach($this->user(),$id,$this->request->getFile('file'));return $this->go('admin/catalog/materials/'.$id,'Lampiran disimpan.');});}
    public function image(int $id){return $this->run(function()use($id){$f=(new CatalogFileService())->image($this->user(),$id);return $this->response->setHeader('Content-Type',$f['mime'])->setHeader('X-Content-Type-Options','nosniff')->setHeader('Cache-Control','private, no-store')->setBody(file_get_contents($f['path']));});}
    public function attachment(int $id){return $this->run(function()use($id){$f=(new CatalogFileService())->attachment($this->user(),$id);return $this->response->download($f['path'],null)->setFileName($f['name'])->setHeader('Cache-Control','no-store')->setHeader('X-Content-Type-Options','nosniff');});}
}
