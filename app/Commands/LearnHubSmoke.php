<?php
namespace App\Commands;

use App\Libraries\ContentCatalog;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

final class LearnHubSmoke extends BaseCommand
{
    protected $group='LearnHub';
    protected $name='learnhub:smoke';
    protected $description='Read-only framework, database and catalog checks for initialization.';
    public function run(array $params)
    {
        if(!in_array(ENVIRONMENT,['development','testing'],true)){CLI::error('Development/testing only.');return 1;}
        try{
            $db=db_connect();$name=$db->query('SELECT DATABASE() AS db')->getRowArray()['db']??'';
            if($name!==(ENVIRONMENT==='testing'?'learnhub_test':'learnhub_db'))throw new \RuntimeException('Unexpected database selected.');
            $schema=json_decode(file_get_contents(ROOTPATH.'docs/schema/schema.json'),true,512,JSON_THROW_ON_ERROR);
            $plan=(new ContentCatalog(rtrim(ROOTPATH,'/\\')))->plan();
            foreach($schema as $table=>$spec){if(!$db->tableExists($table))throw new \RuntimeException('Missing table '.$table);$fields=$db->getFieldNames($table);foreach($spec['columns'] as $c)if(!in_array($c['name'],$fields,true))throw new \RuntimeException('Missing column '.$table.'.'.$c['name']);}
            foreach($plan as $table=>$rows){$count=$db->table($table)->countAllResults();if($count<count($rows))throw new \RuntimeException('Seed incomplete: '.$table);CLI::write($table.': '.$count.' (initial expected '.count($rows).')');}
            $bad=$db->query('SELECT COUNT(*) AS n FROM (SELECT q.id FROM questions q LEFT JOIN question_options o ON o.question_id=q.id WHERE q.publication_status=\'published\' GROUP BY q.id HAVING COUNT(o.id)<>4 OR SUM(o.is_correct)<>1) AS bad')->getRowArray();
            if((int)$bad['n']!==0)throw new \RuntimeException('Published question integrity failed.');
            $bad=$db->query("SELECT COUNT(*) AS n FROM materials WHERE JSON_LENGTH(stages_json)<>7")->getRowArray();if((int)$bad['n']!==0)throw new \RuntimeException('Stage count invalid.');
            $bad=$db->query('SELECT COUNT(*) AS n FROM (SELECT q.id FROM quizzes q LEFT JOIN quiz_questions p ON p.quiz_id=q.id WHERE q.publication_status=\'published\' GROUP BY q.id HAVING COUNT(p.id)<>5 OR SUM(p.weight)<>100) AS bad')->getRowArray();if((int)$bad['n']!==0)throw new \RuntimeException('Quiz pivot integrity failed.');
            foreach($db->table('assets')->select('storage_key')->where('readiness','ready')->get()->getResultArray() as $asset){$key=$asset['storage_key'];if(!is_string($key)||!str_starts_with($key,'assets/')||str_contains($key,'..')||!is_file(FCPATH.$key))throw new \RuntimeException('Asset reference invalid.');}
            CLI::write('PASS: framework boot, selected database, schema columns, seed counts, quiz/lesson and local asset checks.','green');return 0;
        }catch(\Throwable $e){CLI::error('Smoke failed. Check environment, migrate status, seed and logs.');return 1;}
    }
}
