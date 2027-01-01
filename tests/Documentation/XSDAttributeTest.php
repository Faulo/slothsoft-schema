<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Documentation;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XSDAttributeTest
 *
 * @see XSDAttribute
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XSDAttributeTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(XSDAttribute::class), 'Failed to load class ' . XSDAttribute::class . '.');
    }
}