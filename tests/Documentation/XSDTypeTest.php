<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Documentation;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XSDTypeTest
 *
 * @see XSDType
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XSDTypeTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(XSDType::class), 'Failed to load class ' . XSDType::class . '.');
    }
}