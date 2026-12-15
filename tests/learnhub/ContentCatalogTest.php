<?php
use App\Libraries\ContentCatalog;
use CodeIgniter\Test\CIUnitTestCase;

final class ContentCatalogTest extends CIUnitTestCase
{
    public function testCatalogAndSeedPlan(): void
    {
        $plan=(new ContentCatalog(rtrim(ROOTPATH,'/\\')))->plan();
        foreach(['roles'=>2,'categories'=>3,'assets'=>73,'learning_worlds'=>3,'modules'=>6,'materials'=>12,'flashcards'=>29,'challenges'=>7,'questions'=>39,'question_options'=>156,'quizzes'=>3,'quiz_questions'=>15,'assignments'=>3] as $table=>$expected) $this->assertCount($expected,$plan[$table]);
        foreach($plan['materials'] as $row) $this->assertCount(7,json_decode($row['stages_json'],true));
        $this->assertSame(39,array_sum(array_column($plan['question_options'],'is_correct')));
    }
}
