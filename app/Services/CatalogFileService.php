<?php
namespace App\Services;
/** Admin catalogue files are separate from private learner submission files. */
final class CatalogFileService extends BackendStore
{
    private function root(): string {return WRITEPATH.'uploads/catalog';}
    private function store($f,bool $imageOnly): array {
        if(!$f||!$f->isValid()||$f->getSize()<1||$f->getSize()>5242880)throw new AccountException('Pilih file valid maksimal 5 MB.');
        $mime=$f->getMimeType();$types=$imageOnly?['image/png'=>'png','image/jpeg'=>'jpg']:['image/png'=>'png','image/jpeg'=>'jpg','application/pdf'=>'pdf'];$ext=$types[$mime]??null;
        $client=strtolower($f->getClientExtension());if(!$ext||!in_array($client,$ext==='jpg'?['jpg','jpeg']:[$ext],true))throw new AccountException('Tipe dan ekstensi file tidak diizinkan.');
        if($ext==='pdf'){if(file_get_contents($f->getTempName(),false,null,0,5)!=='%PDF-')throw new AccountException('PDF tidak valid.');}elseif(!@getimagesize($f->getTempName()))throw new AccountException('Gambar tidak valid.');
        $root=$this->root();if(is_link(WRITEPATH.'uploads')||is_link($root))throw new \RuntimeException('Unsafe storage');if(!is_dir($root)&&!mkdir($root,0700,true)&&!is_dir($root))throw new \RuntimeException('Storage unavailable');
        $key=bin2hex(random_bytes(24)).'.'.$ext;$size=$f->getSize();$f->move($root,$key);return ['key'=>$key,'mime'=>$mime,'size'=>$size,'label'=>'Lampiran.'.$ext];
    }
    private function resolve(string $key): string {if(!preg_match('/^[a-f0-9]{48}\.(png|jpg|pdf)$/D',$key))throw new AccountException('File tidak tersedia.',404);$path=$this->root().'/'.$key;if(is_link(WRITEPATH.'uploads')||is_link($this->root())||is_link($path)||!is_file($path))throw new AccountException('File tidak tersedia.',404);return $path;}
    public function uploadAsset(array $u,$f,string $name,string $alt): int {
        if(trim($name)===''||mb_strlen($name)>120||trim($alt)===''||mb_strlen($alt)>500)throw new AccountException('Nama dan alt text diperlukan.');$stored=[];
        try{return $this->atomic($u,'admin',function()use($f,$name,$alt,&$stored){$stored=$this->store($f,true);return $this->insert('assets',['content_id'=>'NEW-ASSET-'.strtoupper(bin2hex(random_bytes(8))),'name'=>trim($name),'filename'=>$stored['key'],'alt_text'=>trim($alt),'related_ref'=>'catalog','brief_json'=>'{}','storage_key'=>'catalog/'.$stored['key'],'mime_type'=>$stored['mime'],'byte_size'=>$stored['size'],'readiness'=>'ready','publication_status'=>'draft','display_order'=>1]);});}catch(\Throwable $e){if($stored)@unlink($this->root().'/'.$stored['key']);throw $e;}
    }
    public function attach(array $u,int $id,$file): void {$stored=[];try{$this->atomic($u,'admin',function()use($id,$file,&$stored){$m=$this->db->query('SELECT * FROM materials WHERE id=? FOR UPDATE',[$id])->getRowArray();if(!$m)throw new AccountException('Materi tidak tersedia.',404);$stored=$this->store($file,false);$this->update('materials',['id'=>$id],['attachment_key'=>'catalog/'.$stored['key'],'attachment_mime'=>$stored['mime'],'attachment_size'=>$stored['size'],'attachment_label'=>$stored['label'],'version'=>(int)$m['version']+1,'updated_at'=>(new \DateTimeImmutable('now',new \DateTimeZone('UTC')))->format('Y-m-d H:i:s.u')]);});}catch(\Throwable $e){if($stored)@unlink($this->root().'/'.$stored['key']);throw $e;}}
    public function image(array $u,int $id): array {$r=$this->row('assets',['id'=>$id]);if($u['role']!=='admin'&&($r['publication_status']!=='published'||$r['readiness']!=='ready'))throw new AccountException('Aset tidak tersedia.',404);if(!str_starts_with($r['storage_key']??'','catalog/')||!in_array($r['mime_type'],['image/png','image/jpeg'],true))throw new AccountException('Aset tidak tersedia.',404);return ['path'=>$this->resolve(substr($r['storage_key'],8)),'mime'=>$r['mime_type']];}
    public function attachment(array $u,int $id): array {$m=$u['role']==='admin'?$this->row('materials',['id'=>$id]):$this->material($id);if($u['role']!=='admin')$this->enrolled((int)$u['id'],(int)$m['world_id']);if(!str_starts_with($m['attachment_key']??'','catalog/'))throw new AccountException('Lampiran tidak tersedia.',404);return ['path'=>$this->resolve(substr($m['attachment_key'],8)),'name'=>$m['attachment_label']];}
}
