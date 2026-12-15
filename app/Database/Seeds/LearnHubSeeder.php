<?php
namespace App\Database\Seeds;

use App\Libraries\ContentCatalog;
use CodeIgniter\Database\Seeder;
use RuntimeException;

/** Initial, non-overwriting seed. No credentials or runtime learner rows. */
final class LearnHubSeeder extends Seeder
{
    public function run()
    {
        $cloud = ENVIRONMENT === 'production'
            && PHP_SAPI === 'cli'
            && getenv('LEARNHUB_PRODUCTION_INIT') === '1'
            && (bool) getenv('RAILWAY_ENVIRONMENT_ID');
        $target = (string) getenv('LEARNHUB_INIT_DATABASE');
        if ($cloud && ($target === '' || in_array($target, ['learnhub_db', 'learnhub_test'], true))) {
            throw new \RuntimeException('Invalid cloud initialization target.');
        }
        if (!$cloud && !in_array(ENVIRONMENT, ['development','testing'], true)) throw new RuntimeException('Initial seed restricted to development/testing.');
        $plan=(new ContentCatalog(rtrim(ROOTPATH,'/\\')))->plan();
        $db=$this->db;
        $name=$db->query('SELECT DATABASE() AS db')->getRowArray()['db']??'';
        $expected=$cloud?$target:(ENVIRONMENT==='testing'?'learnhub_test':'learnhub_db');
        if($name!==$expected) throw new RuntimeException('Unexpected database; expected '.$expected.'. No data written.');
        $db->query("SET time_zone = '+00:00'");
        // A connection-scoped lock prevents parallel seed runs. Do not run during editing.
        $lock=$db->query('SELECT GET_LOCK(?, 10) AS acquired',['learnhub_seed_'.$name])->getRowArray();
        if((int)($lock['acquired']??0)!==1) throw new RuntimeException('Seed lock unavailable.');
        try {
            $db->transException(true)->transBegin();
            $hasContent=false;
            foreach($plan as $table=>$rows){if($db->table($table)->countAllResults()>0){$hasContent=true;break;}}
            if($hasContent){
                // Existing master data must not be changed. On rerun verify all canonical IDs/pivots exist.
                foreach($plan as $table=>$rows) foreach($rows as $row){
                    $where=$this->identity($table,$row);
                    if($db->table($table)->where($where)->countAllResults()!==1) throw new RuntimeException('Nonempty or partial catalog. No changes made. Use reviewed content update instead of initial seed.');
                }
                if(!$db->transStatus()||!$db->transCommit()) throw new RuntimeException('Seed check transaction failed.');
                echo "Seed already present; no content changed.\n";return;
            }
            $publish=[];
            foreach($plan as $table=>$rows){
                foreach($rows as $row){
                    $resolved=$this->resolve($row);
                    if(array_key_exists('publication_status',$resolved)){
                        $publish[]=[$table,$resolved['content_id'],$resolved['publication_status']];
                        $resolved['publication_status']='draft';
                    }
                    if(!$db->table($table)->insert($resolved)) throw new RuntimeException('Insert failed: '.$table);
                }
            }
            // Content, key alignment and files were validated before insert. Publish only as an atomic final step.
            foreach($publish as [$table,$id,$status]) if(!$db->table($table)->where('content_id',$id)->update(['publication_status'=>$status])) throw new RuntimeException('Publication failed: '.$table);
            if(!$db->transStatus()||!$db->transCommit()) throw new RuntimeException('Seed transaction failed.');
            echo 'Seed inserted '.array_sum(array_map('count',$plan))." master rows. Learner history untouched.\n";
        } catch(\Throwable $e){$db->transRollback();throw $e;}
        finally{$db->query('SELECT RELEASE_LOCK(?)',['learnhub_seed_'.$name]);}
    }
    private function resolve(array $row): array
    {
        foreach($row as $col=>$value){if(!is_array($value))continue;
            $found=$this->db->table($value['table'])->select('id')->where($value['column'],$value['value'])->get()->getRowArray();
            if(!$found)throw new RuntimeException('Missing seed FK: '.$value['table'].'/'.$value['value']);
            $row[$col]=(int)$found['id'];
        }
        return $row;
    }
    private function identity(string $table,array $row): array
    {
        if(isset($row['content_id']))return ['content_id'=>$row['content_id']];
        if($table==='roles')return ['code'=>$row['code']];
        if($table==='categories')return ['slug'=>$row['slug']];
        if($table==='quiz_questions')return $this->resolve(['quiz_id'=>$row['quiz_id'],'question_id'=>$row['question_id']]);
        throw new RuntimeException('Unknown identity: '.$table);
    }
}
