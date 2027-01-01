<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Documentation;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XSDAnnotationTest
 *
 * @see XSDAnnotation
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XSDAnnotationTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(XSDAnnotation::class), 'Failed to load class ' . XSDAnnotation::class . '.');
    }
}