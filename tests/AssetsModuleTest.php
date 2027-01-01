<?php
declare(strict_types = 1);

namespace Slothsoft\Schema;

use DOMXPath;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use Slothsoft\Core\DOMHelper;
use Slothsoft\Farah\FarahUrl\FarahUrl;
use Slothsoft\Farah\FarahUrl\FarahUrlAuthority;
use Slothsoft\Farah\Module\Module;
use Slothsoft\FarahTesting\Module\AbstractModuleTest;

class AssetsModuleTest extends AbstractModuleTest {
    
    protected static function getManifestAuthority(): FarahUrlAuthority {
        return FarahUrlAuthority::createFromVendorAndModule('slothsoft', 'schema');
    }
    
    #[RunInSeparateProcess]
    public function testSchemaInfoListsVersionsNewestFirstWhenVersionIsOmitted(): void {
        $url = FarahUrl::createFromReference('farah://slothsoft@schema/api/info?schema=farah%3A%2F%2Fslothsoft%40schema%2Fschema%2Fpresskit#xml');
        $result = Module::resolveToResult($url);
        $this->assertSame('application/xml', $result->lookupMimeType());
        
        $xpath = new DOMXPath($result->lookupDOMWriter()->toDocument());
        $xpath->registerNamespace('ssv', DOMHelper::NS_SCHEMA_VERSIONING);
        $this->assertSame(2.0, $xpath->evaluate('count(/schema-info/ssv:info)'));
        $this->assertSame('Presskit Schema', $xpath->evaluate('string(/schema-info/ssv:info[1]/ssv:name)'));
        $this->assertSame('1.1', $xpath->evaluate('string(/schema-info/ssv:info[1]/ssv:version)'));
        $this->assertSame('1.0', $xpath->evaluate('string(/schema-info/ssv:info[2]/ssv:version)'));
    }
    
    #[RunInSeparateProcess]
    public function testSchemaManifestUsesTheRequestedVersion(): void {
        $url = FarahUrl::createFromReference('farah://slothsoft@schema/api/manifest?schema=farah%3A%2F%2Fslothsoft%40schema%2Fschema%2Fpresskit&version=1.1#xml');
        $result = Module::resolveToResult($url);
        $this->assertSame('application/xml', $result->lookupMimeType());
        
        $xpath = new DOMXPath($result->lookupDOMWriter()->toDocument());
        $this->assertSame(1.0, $xpath->evaluate('count(/schema-manifest/manifest)'));
        $this->assertTrue($xpath->evaluate('boolean(/schema-manifest/manifest/element[@name="jam"])'));
    }
}
