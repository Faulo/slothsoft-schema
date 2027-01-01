<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Assets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * SchemaParameterFilterTest
 *
 * @see SchemaParameterFilter
 *
 * @internal
 *
 * @todo auto-generated
 */
final class SchemaParameterFilterTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(SchemaParameterFilter::class), 'Failed to load class ' . SchemaParameterFilter::class . '.');
    }
}