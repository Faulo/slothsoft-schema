<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Documentation;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XSDElementTest
 *
 * @see XSDElement
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XSDElementTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(XSDElement::class), 'Failed to load class ' . XSDElement::class . '.');
    }
}