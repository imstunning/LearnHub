<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Security\Exceptions\SecurityException;

final class AuthRouteTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testAUTH07LoginForm(): void
    {
        $this->get('login')->assertOK();
    }

    public function testAUTH08GuestExplorerRedirect(): void
    {
        $this->withSession([])
            ->get('explorer')
            ->assertStatus(303);
    }

    public function testAUTH09GuestAdminRedirect(): void
    {
        $this->withSession([])
            ->get('admin/users')
            ->assertStatus(303);
    }

    public function testAUTH10LogoutNotGet(): void
    {
        $this->expectException(PageNotFoundException::class);

        $this->get('logout');
    }

    public function testAUTH11NoCsrfMutation(): void
    {
        $this->expectException(SecurityException::class);

        $this->post('login', [
            'username' => 'synthetic',
            'password' => 'not-a-real-password'
        ]);
    }
}