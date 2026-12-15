<?php
namespace App\Libraries;

/** The internal JSON catalog is the sole seed source. No HTTP exposure. */
final class ContentCatalog
{
    private array $data = [];
    private array $index = [];
    public function __construct(private string $root)
    {
        foreach (['assets','worlds','modules','lessons','flashcards','challenges','questions','quizzes','assignments','discovery_starter'] as $type) {
            $rows = json_decode(file_get_contents($root . '/content/' . $type . '.json'), true, 512, JSON_THROW_ON_ERROR);
            $this->require(is_array($rows) && array_is_list($rows) && count($rows) > 0, 'Invalid list: '.$type);
            $this->data[$type] = $rows;
            foreach ($rows as $row) {
                $id = $row['id'] ?? '';
                $this->require(is_string($id) && preg_match('/^[A-Z0-9-]{1,64}$/D', $id) === 1 && !isset($this->index[$type][$id]), 'Invalid/duplicate ID: '.$type);
                $this->index[$type][$id] = $row;
            }
        }
        $this->validate();
    }
    private function require(bool $ok, string $msg): void { if (!$ok) throw new \RuntimeException($msg); }
    private function get(string $type, string $id): array
    { $this->require(isset($this->index[$type][$id]), 'Missing reference '.$type.'/'.$id); return $this->index[$type][$id]; }
    private function asset(?string $id): void { if ($id !== null) $this->get('assets',$id); }
    private function json(mixed $v): string { return json_encode($v, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); }
    private function pick(array $row, array $fields): array { return array_intersect_key($row,array_flip($fields)); }
    private function ref(string $table, ?string $id, string $column='content_id'): ?array { return $id === null ? null : ['table'=>$table,'column'=>$column,'value'=>$id]; }
    private function publication(array $r): array
    { $this->require(in_array($r['publication_status'],['draft','published','archived'],true) && is_int($r['display_order']) && $r['display_order']>0, 'Invalid publication/order '.$r['id']); return ['content_id'=>$r['id'],'publication_status'=>$r['publication_status'],'display_order'=>$r['display_order']]; }
    private function validate(): void
    {
        $all=[]; $register=function(string $id)use(&$all){$this->require(!isset($all[$id]),'Duplicate global ID '.$id);$all[$id]=true;};
        foreach($this->data as $rows) foreach($rows as $r){$register($r['id']);$this->publication($r);}
        foreach($this->data['assets'] as $r){
            $rel=$r['public_path']; $this->require(preg_match('#^assets/[a-zA-Z0-9_/-]+\.svg$#D',$rel)===1 && !str_contains($rel,'..'),'Invalid asset path '.$r['id']);
            $path=$this->root.'/public/'.$rel;
            $this->require(is_file($path) && filesize($path)===$r['byte_size'] && hash_file('sha256',$path)===$r['sha256'],'Missing/modified asset '.$r['id']);
            $this->require(is_string($r['alt_text']) && trim($r['alt_text'])!=='','Missing alt '.$r['id']);
        }
        foreach($this->data['worlds'] as $r){$this->asset($r['asset_id']);$this->require(preg_match('/^#[0-9a-fA-F]{6}$/D',$r['accent_color'])===1,'Invalid accent');foreach($r['module_ids'] as $id)$this->require($this->get('modules',$id)['world_id']===$r['id'],'Module world mismatch');foreach($r['lesson_ids'] as $id)$this->require($this->get('lessons',$id)['world_id']===$r['id'],'Lesson world mismatch');$this->require($this->get('assignments',$r['assignment_id'])['world_id']===$r['id'],'Assignment mismatch');$this->require($this->get('discovery_starter',$r['discovery_starter_id'])['world_id']===$r['id'],'Starter mismatch');}
        foreach($this->data['modules'] as $r){$this->get('worlds',$r['world_id']);$this->asset($r['asset_id']);foreach($r['lesson_ids'] as $id)$this->require($this->get('lessons',$id)['module_id']===$r['id'],'Module lesson mismatch');}
        foreach($this->data['lessons'] as $r){
            $this->require($this->get('modules',$r['module_id'])['world_id']===$r['world_id'],'Lesson scope mismatch');$this->asset($r['asset_id']);$this->require(array_column($r['stages'],'order')===[1,2,3,4,5,6,7],'Lesson needs 7 ordered stages');
            foreach($r['stages'] as $s){$register($s['id']);$this->asset($s['asset_id']??null);}
            $activity=$r['stages'][3]['activity'];$this->require($activity['id']===$r['activity_id'],'Activity mismatch');
            // A matching activity ID can reference the same challenge's master ID.
            if($activity['type']==='flashcard'){$register($activity['id']);foreach($activity['flashcard_ids'] as $id)$this->require($this->get('flashcards',$id)['lesson_id']===$r['id'],'Flashcard scope');}
            elseif($activity['type']==='matching'){$this->require($this->get('challenges',$activity['id'])['lesson_id']===$r['id'],'Challenge scope');}
            else throw new \RuntimeException('Unsupported P0 activity');
            $this->require(count($r['quick_check_ids'])===2,'Quick Check count');
            foreach($r['quick_check_ids'] as $id){$q=$this->get('questions',$id);$this->require($q['lesson_id']===$r['id']&&in_array($q['usage'],['practice','both'],true),'Practice scope');}
            foreach($r['formal_question_ids'] as $id){$q=$this->get('questions',$id);$this->require($q['lesson_id']===$r['id']&&in_array($q['usage'],['quiz','both'],true),'Quiz scope');}
            foreach($r['prerequisite_lesson_ids'] as $id)$this->get('lessons',$id);
        }
        foreach($this->data['flashcards'] as $r){$this->require($this->get('lessons',$r['lesson_id'])['world_id']===$r['world_id'],'Flashcard scope');$this->asset($r['asset_id']);}
        foreach($this->data['challenges'] as $r){
            $this->require($r['type']==='matching' && $this->get('lessons',$r['lesson_id'])['world_id']===$r['world_id'],'Challenge scope');$this->asset($r['illustration_asset_id']);
            $l=array_column($r['left_items'],'id');$rr=array_column($r['right_items'],'id');$n=count($l);$this->require($n>=2&&$n<=6&&count($rr)===$n&&count($r['correct_pairs'])===$n,'Matching size');
            foreach(array_merge($r['left_items'],$r['right_items']) as $item){$register($item['id']);$this->asset($item['asset_id']);}
            $pl=array_column($r['correct_pairs'],'left_id');$pr=array_column($r['correct_pairs'],'right_id');sort($l);sort($rr);sort($pl);sort($pr);$this->require($l===$pl&&$rr===$pr,'Matching must be bijection');
        }
        foreach($this->data['questions'] as $r){
            $this->require($this->get('lessons',$r['lesson_id'])['world_id']===$r['world_id'],'Question scope');$this->asset($r['prompt_asset_id']);$this->require($r['prompt_asset_id']===null||trim($r['prompt_alt_text']??'')!=='','Prompt alt');
            $this->require(count($r['options'])===4&&array_column($r['options'],'display_order')===[1,2,3,4]&&count(array_unique(array_column($r['options'],'text')))===4&&in_array($r['correct_option_id'],array_column($r['options'],'id'),true),'Invalid options/key '.$r['id']);
            $this->require(in_array($r['visual_mode'],['text','image','image_label'],true),'Invalid visual mode');
            foreach($r['options'] as $o){$register($o['id']);$this->asset($o['asset_id']);$this->require($r['visual_mode']==='text'||($o['asset_id']!==null&&trim($o['asset_alt_text']??'')!==''),'Missing visual option '.$o['id']);}
        }
        foreach($this->data['quizzes'] as $r){$this->get('worlds',$r['world_id']);$refs=$r['question_refs'];$this->require(count($refs)===5&&array_sum(array_column($refs,'weight'))===100&&count(array_unique(array_column($refs,'question_id')))===5&&array_column($refs,'display_order')===[1,2,3,4,5],'Quiz refs');foreach($refs as $p){$q=$this->get('questions',$p['question_id']);$this->require($q['world_id']===$r['world_id']&&in_array($q['usage'],['quiz','both'],true),'Quiz question scope');}}
        foreach($this->data['assignments'] as $r){$this->get('worlds',$r['world_id']);$this->require(array_sum(array_column($r['rubric'],'max_points'))===100,'Rubric total');}
        foreach($this->data['discovery_starter'] as $r){$l=$this->get('lessons',$r['lesson_id']);$this->require($l['world_id']===$r['world_id']&&$l['activity_id']===$r['activity_id'],'Starter reference');$this->asset($r['asset_id']);}
    }
    /** Maps canonical records into FK-aware rows; refs are resolved at insert time. */
    public function plan(): array
    {
        $p=['roles'=>[['code'=>'explorer','label'=>'Explorer'],['code'=>'admin','label'=>'Admin/Educator']],'categories'=>[],'assets'=>[],'learning_worlds'=>[],'modules'=>[],'materials'=>[],'flashcards'=>[],'challenges'=>[],'questions'=>[],'question_options'=>[],'quizzes'=>[],'quiz_questions'=>[],'assignments'=>[]];
        $cats=[];foreach($this->data['worlds'] as $r){$c=$r['category_suggestion'];$cats[$c]=['name'=>$c,'slug'=>strtolower(preg_replace('/[^a-zA-Z0-9]+/','-',$c))];}$p['categories']=array_values($cats);
        foreach($this->data['assets'] as $r)$p['assets'][]=$this->publication($r)+['name'=>$r['name'],'filename'=>$r['filename'],'alt_text'=>$r['alt_text'],'related_ref'=>$r['related_id'],'brief_json'=>$this->json($this->pick($r,['purpose','description','composition','required_text','format','priority','reusability','sha256','license_note'])),'storage_key'=>$r['public_path'],'mime_type'=>'image/svg+xml','byte_size'=>$r['byte_size'],'readiness'=>'ready'];
        foreach($this->data['worlds'] as $r)$p['learning_worlds'][]=$this->publication($r)+$this->pick($r,['name','display_title','tagline','short_description','full_description','accent_color'])+['category_id'=>$this->ref('categories',$r['category_suggestion'],'name'),'asset_id'=>$this->ref('assets',$r['asset_id']),'metadata_json'=>$this->json($this->pick($r,['objectives','target_level','duration_minutes','outcomes','activity_types','illustration_concept','mascot_concept','interest_rationale'])),'starter_json'=>$this->json($this->get('discovery_starter',$r['discovery_starter_id']))];
        foreach($this->data['modules'] as $r)$p['modules'][]=$this->publication($r)+$this->pick($r,['title','description'])+['world_id'=>$this->ref('learning_worlds',$r['world_id']),'asset_id'=>$this->ref('assets',$r['asset_id'])];
        foreach($this->data['lessons'] as $r)$p['materials'][]=$this->publication($r)+$this->pick($r,['title','objective','core_concept'])+['module_id'=>$this->ref('modules',$r['module_id']),'asset_id'=>$this->ref('assets',$r['asset_id']),'duration_min'=>$r['duration_minutes']['min'],'duration_max'=>$r['duration_minutes']['max'],'stages_json'=>$this->json($r['stages']),'metadata_json'=>$this->json($this->pick($r,['admin_metadata','backend_requirements','prerequisite_lesson_ids','source_reference']))];
        foreach($this->data['flashcards'] as $r)$p['flashcards'][]=$this->publication($r)+$this->pick($r,['front','back','illustration_description','learning_objective'])+['material_id'=>$this->ref('materials',$r['lesson_id']),'asset_id'=>$this->ref('assets',$r['asset_id'])];
        foreach($this->data['challenges'] as $r)$p['challenges'][]=$this->publication($r)+$this->pick($r,['name','type','learning_objective','instructions'])+['material_id'=>$this->ref('materials',$r['lesson_id']),'asset_id'=>$this->ref('assets',$r['illustration_asset_id']),'payload_json'=>$this->json($this->pick($r,['left_items','right_items','correct_pairs','success_feedback','retry_feedback','illustration_requirements','completion_condition','interaction_behavior','accessibility_alternative']))];
        foreach($this->data['questions'] as $r){$p['questions'][]=$this->publication($r)+$this->pick($r,['usage','text','explanation','difficulty','learning_objective','visual_mode','prompt_alt_text'])+['material_id'=>$this->ref('materials',$r['lesson_id']),'world_id'=>$this->ref('learning_worlds',$r['world_id']),'prompt_asset_id'=>$this->ref('assets',$r['prompt_asset_id'])];foreach($r['options'] as $o)$p['question_options'][]=['content_id'=>$o['id'],'question_id'=>$this->ref('questions',$r['id']),'text'=>$o['text'],'is_correct'=>(int)($o['id']===$r['correct_option_id']),'incorrect_feedback'=>$r['incorrect_feedback'][$o['id']]??null,'display_order'=>$o['display_order'],'asset_id'=>$this->ref('assets',$o['asset_id']),'asset_alt_text'=>$o['asset_alt_text']];}
        foreach($this->data['quizzes'] as $r){$p['quizzes'][]=$this->publication($r)+$this->pick($r,['title','description','instructions'])+['world_id'=>$this->ref('learning_worlds',$r['world_id']),'metadata_json'=>$this->json($this->pick($r,['learning_objectives','max_score','scoring']))];foreach($r['question_refs'] as $o)$p['quiz_questions'][]=['quiz_id'=>$this->ref('quizzes',$r['id']),'question_id'=>$this->ref('questions',$o['question_id']),'position'=>$o['display_order'],'weight'=>$o['weight']];}
        foreach($this->data['assignments'] as $r)$p['assignments'][]=$this->publication($r)+$this->pick($r,['title','description'])+['world_id'=>$this->ref('learning_worlds',$r['world_id']),'content_json'=>$this->json($this->pick($r,['learning_objective','step_by_step','expected_deliverable','submission_format','example_answer','rubric','feedback_examples','safety_privacy']))];
        return $p;
    }
}
