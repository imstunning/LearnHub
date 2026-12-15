<?php
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class PreviewRouteTest extends CIUnitTestCase
{
    use FeatureTestTrait;
    public function testFrameworkHome(): void { $this->get('/')->assertOK(); }
    public function testPreviewUnavailableOutsideDevelopment(): void { $this->get('dev/learnhub')->assertStatus(404); }
}
