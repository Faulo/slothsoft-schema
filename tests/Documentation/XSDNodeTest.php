<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Documentation;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * XSDNodeTest
 *
 * @see XSDNode
 *
 * @internal
 *
 * @todo auto-generated
 */
final class XSDNodeTest extends TestCase {
    
    #[Test]
    public function testClassExists(): void {
        $this->assertTrue(class_exists(XSDNode::class), 'Failed to load class ' . XSDNode::class . '.');
    }
}