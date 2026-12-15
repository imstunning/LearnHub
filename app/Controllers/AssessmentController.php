<?php
namespace App\Controllers;
use App\Services\QuizService;
final class AssessmentController extends AccountControllerBase
{
    public function start(int $id){return $this->run(function()use($id){$this->onlyFields(['key']);$a=(new QuizService())->start($this->user(),$id,(string)$this->post('key'));return $this->go('explorer/attempt/'.$a);});}
    public function attempt(int $id){return $this->run(fn()=>$this->page('backend/quiz',['user'=>$this->user(),'a'=>(new QuizService())->attempt((int)$this->user()['id'],$id)]));}
    public function answer(int $id){return $this->run(function()use($id){$this->onlyFields(['question','option','version']);(new QuizService())->answer($this->user(),$id,(string)$this->post('question'),(string)$this->post('option'),(int)$this->post('version'));return $this->go('explorer/attempt/'.$id,'Jawaban tersimpan.');});}
    public function submit(int $id){return $this->run(function()use($id){$this->onlyFields(['version']);(new QuizService())->submit($this->user(),$id,(int)$this->post('version'));return $this->go('explorer/attempt/'.$id,'Kuis selesai.');});}
}
