<?php
use CodeIgniter\Test\CIUnitTestCase;

/** Read-only integration test. Requires explicit opt-in and a seeded testing DB. */
final class DatabaseFoundationTest extends CIUnitTestCase
{
    public function testIsolatedSchemaAndContent(): void
    {
        if(getenv('LEARNHUB_TEST_DB')!=='1')$this->markTestSkipped('Set LEARNHUB_TEST_DB=1 after seeding isolated learnhub_test.');
        $this->assertSame('testing',ENVIRONMENT);
        $db=db_connect('tests');
        $this->assertSame('learnhub_test',$db->query('SELECT DATABASE() AS db')->getRowArray()['db']);
        $schema=json_decode(file_get_contents(ROOTPATH.'docs/schema/schema.json'),true,512,JSON_THROW_ON_ERROR);
        foreach($schema as $table=>$spec){$this->assertTrue($db->tableExists($table));foreach($spec['columns'] as $c)$this->assertContains($c['name'],$db->getFieldNames($table));}
        $this->assertSame(12,(int)$db->table('materials')->countAllResults());
        $this->assertSame(156,(int)$db->table('question_options')->countAllResults());
        $this->assertSame(15,(int)$db->table('quiz_questions')->countAllResults());
        $fk=$db->query("SELECT COUNT(*) AS n FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL")->getRowArray();
        $this->assertSame(41,(int)$fk['n']);
        $guard=$db->query("SELECT COUNT(*) AS n FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND COLUMN_NAME IN ('active_guard','target_guard') AND EXTRA LIKE '%GENERATED%'")->getRowArray();
        $this->assertSame(2,(int)$guard['n']);
    }
}
