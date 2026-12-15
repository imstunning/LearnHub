<?php
use App\Services\{AccountRules,AccountException};
use CodeIgniter\Test\CIUnitTestCase;

final class AccountRulesTest extends CIUnitTestCase
{
    public function testAUTH01ValidInputsAndGeneratedSecret(): void
    {
        $this->assertSame('demo_explorer',AccountRules::username('demo_explorer'));
        $this->assertSame('Piko',AccountRules::nickname(' Piko '));
        $p=AccountRules::temporary();$this->assertSame(24,strlen($p));$this->assertNotSame($p,AccountRules::temporary());
        $this->assertSame($p,AccountRules::password($p));$this->assertTrue(password_verify($p,password_hash($p,PASSWORD_DEFAULT)));
    }
    public function testAUTH02RejectInvalidUsername(): void {$this->expectException(AccountException::class);AccountRules::username('Admin!');}
    public function testAUTH03RejectShortPassword(): void {$this->expectException(AccountException::class);AccountRules::password('short');}
    public function testAUTH04RejectArrayAndUnverified(): void {$this->expectException(AccountException::class);AccountRules::confirmation(['1']);}
    public function testAUTH05RejectEmptyNickname(): void {$this->expectException(AccountException::class);AccountRules::nickname(' ');}
}
