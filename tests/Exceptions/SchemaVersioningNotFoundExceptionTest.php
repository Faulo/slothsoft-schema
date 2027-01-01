<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Exceptions;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * SchemaVersioningNotFoundExceptionTest
 *
 * @see SchemaVersioningNotFoundException
 *
 * @internal
 *
 * @todo auto-generated
 */
final class SchemaVersioningNotFoundExceptionTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(SchemaVersioningNotFoundException::class), 'Failed to load class ' . SchemaVersioningNotFoundException::class . '.');
    }
}