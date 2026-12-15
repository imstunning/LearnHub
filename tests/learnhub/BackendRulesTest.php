<?php
use App\Services\BackendStore;
use CodeIgniter\Test\CIUnitTestCase;
final class BackendRulesTest extends CIUnitTestCase
{
    public function testRequestKeysHaveExpectedShape(): void{$a=BackendStore::key();$b=BackendStore::key();$this->assertMatchesRegularExpression('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/D',$a);$this->assertNotSame($a,$b);}
    public function testJsonRoundtrip(): void{$d=['text'=>'Piko — belajar','options'=>[['id'=>1]]];$this->assertSame($d,BackendStore::decode(BackendStore::encode($d)));}
    public function testInvalidJsonRejected(): void{$this->expectException(JsonException::class);BackendStore::decode('{invalid');}
}
