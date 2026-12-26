<?php
/**
 * Tests for SslSekuwa
 */

use PHPUnit\Framework\TestCase;
use Sslsekuwa\Sslsekuwa;

class SslsekuwaTest extends TestCase {
    private Sslsekuwa $instance;

    protected function setUp(): void {
        $this->instance = new Sslsekuwa(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Sslsekuwa::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
