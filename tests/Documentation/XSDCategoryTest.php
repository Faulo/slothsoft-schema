<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Documentation;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XSDCategoryTest
 *
 * @see XSDCategory
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XSDCategoryTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(XSDCategory::class), 'Failed to load class ' . XSDCategory::class . '.');
    }
}