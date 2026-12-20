<?php
/**
 * Tests for meshmarket
 */

use PHPUnit\Framework\TestCase;
use Meshmarket\Meshmarket;

class MeshmarketTest extends TestCase {
    private Meshmarket $instance;

    protected function setUp(): void {
        $this->instance = new Meshmarket(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Meshmarket::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
