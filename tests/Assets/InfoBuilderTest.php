<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Assets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * InfoBuilderTest
 *
 * @see InfoBuilder
 *
 * @internal
 *
 * @todo auto-generated
 */
final class InfoBuilderTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(InfoBuilder::class), 'Failed to load class ' . InfoBuilder::class . '.');
    }
}