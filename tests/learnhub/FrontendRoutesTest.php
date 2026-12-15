<?php
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/** Public route smoke. No database mutations. Authenticated routes covered by QA runner. */
final class FrontendRoutesTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    public function testLandingUsesProductionView(): void
    {
        $r=$this->withSession([])->get('/');
        $r->assertStatus(200);
        $r->assertSee('Dunia besar, rasa ingin tahu kecil.');
        $r->assertSee('Coding Adventure');
        $r->assertSee('English Adventure');
        $r->assertSee('Little Scientist');
    }
    public function testLoginStillRenders(): void
    {
        $r=$this->withSession([])->get('login');
        $r->assertStatus(200);
        $r->assertSee('Masuk ke LearnHub');
    }
    public function testGuestCannotAccessExplorerDashboard(): void
    {
        $this->withSession([])->get('explorer')->assertStatus(303);
    }
    public function testGuestCannotAccessAdminDashboard(): void
    {
        $this->withSession([])->get('admin')->assertStatus(303);
    }
}
