<?php
/**
 * Tests for LdapLadoo
 */

use PHPUnit\Framework\TestCase;
use Ldapladoo\Ldapladoo;

class LdapladooTest extends TestCase {
    private Ldapladoo $instance;

    protected function setUp(): void {
        $this->instance = new Ldapladoo(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ldapladoo::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
