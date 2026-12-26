<?php
declare(strict_types = 1);

namespace Slothsoft\Schema\Assets;

use Slothsoft\Core\DOMHelper;
use Slothsoft\Core\IO\Writable\Delegates\DOMWriterFromElementDelegate;
use Slothsoft\Farah\FarahUrl\FarahUrlArguments;
use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;
use Slothsoft\Farah\Module\Asset\AssetInterface;
use Slothsoft\Farah\Module\Asset\ExecutableBuilderStrategy\ExecutableBuilderStrategyInterface;
use Slothsoft\Farah\Module\Executable\ExecutableStrategies;
use Slothsoft\Farah\Module\Executable\ResultBuilderStrategy\DOMWriterResultBuilder;
use Slothsoft\Farah\Module\Executable\ResultBuilderStrategy\NullResultBuilder;
use Slothsoft\Schema\Exceptions\SchemaVersioningNotFoundException;
use DOMDocument;
use DOMElement;

class InfoBuilder implements ExecutableBuilderStrategyInterface {
    
    public function buildExecutableStrategies(AssetInterface $context, FarahUrlArguments $args, AssetArgumentsInterface $typedArgs): ExecutableStrategies {
        assert($typedArgs instanceof SchemaArguments);
        if ($typedArgs->schema) {
            $schemaVersions = SchemaParameterFilter::createSchemaVersions($typedArgs->schema, $typedArgs->version);
            $closure = function (DOMDocument $targetDoc) use ($schemaVersions): DOMElement {
                $rootNode = $targetDoc->createElement('schema-info');
                foreach ($schemaVersions as $url) {
                    $schemaDoc = new DOMDocument();
                    $schemaDoc->load("$url#xml");
                    if ($versionNode = $schemaDoc->getElementsByTagNameNS(DOMHelper::NS_SCHEMA_VERSIONING, 'info')->item(0)) {
                        $versionNode = $targetDoc->importNode($versionNode, true);
                        assert($versionNode instanceof DOMElement);
                        $versionNode->setAttribute('url', (string) $url);
                        $rootNode->appendChild($versionNode);
                    } else {
                        throw new SchemaVersioningNotFoundException("<ssv:info> not found for schema '$url'");
                    }
                }
                return $rootNode;
            };
            $writer = new DOMWriterFromElementDelegate($closure);
            $resultBuilder = new DOMWriterResultBuilder($writer, 'info.xml');
        } else {
            $resultBuilder = new NullResultBuilder();
        }
        return new ExecutableStrategies($resultBuilder);
    }
}
