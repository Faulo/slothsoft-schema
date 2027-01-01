<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Assets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * SchemaArgumentsTest
 *
 * @see SchemaArguments
 *
 * @internal
 *
 * @todo auto-generated
 */
final class SchemaArgumentsTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(SchemaArguments::class), 'Failed to load class ' . SchemaArguments::class . '.');
    }
}