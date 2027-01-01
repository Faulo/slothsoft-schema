<?php
declare(strict_types = 1);

namespace Slothsoft\Schema;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * DataElementTest
 *
 * @see DataElement
 *
 * @internal
 *
 * @todo auto-generated
 */
final class DataElementTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(DataElement::class), 'Failed to load class ' . DataElement::class . '.');
    }
}