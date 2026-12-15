<?php
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Security\Exceptions\SecurityException;
final class BackendRouteTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    public function testGuestCannotAccessLearning(): void{$this->withSession([])->get('explorer/learn')->assertStatus(303);}
    public function testGuestCannotAccessCatalog(): void{$this->withSession([])->get('admin/catalog')->assertStatus(303);}
    public function testGuestCannotAccessPrivateSubmission(): void{$this->withSession([])->get('explorer/submission/file/1')->assertStatus(303);}
    public function testCsrfRejectsCompletionWithoutToken(): void{$this->expectException(SecurityException::class);$this->post('explorer/lesson/1/complete');}
}
