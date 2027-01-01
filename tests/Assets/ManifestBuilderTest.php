<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Assets;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * ManifestBuilderTest
 *
 * @see ManifestBuilder
 *
 * @internal
 *
 * @todo auto-generated
 */
final class ManifestBuilderTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(ManifestBuilder::class), 'Failed to load class ' . ManifestBuilder::class . '.');
    }
}