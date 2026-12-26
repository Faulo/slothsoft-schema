<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Assets;

use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;

/** @internal */
final readonly class SchemaArguments implements AssetArgumentsInterface {
    public function __construct(public string $schema, public string $version) {
    }
}
