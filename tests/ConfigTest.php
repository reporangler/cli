<?php

namespace RepoRangler\Cli\Tests;

use PHPUnit\Framework\TestCase;
use RepoRangler\Cli\Config;

class ConfigTest extends TestCase
{
    protected function setUp()
    {
        parent::setUp();
        Config::$state = Config::DEFAULTS;
    }

    public function testDefaultEndpointsExist()
    {
        $endpoints = Config::DEFAULTS['endpoints'];
        $this->assertArrayHasKey('auth', $endpoints);
        $this->assertArrayHasKey('metadata', $endpoints);
        $this->assertArrayHasKey('php', $endpoints);
        $this->assertArrayHasKey('npm', $endpoints);
        $this->assertArrayHasKey('storage', $endpoints);
    }

    public function testDefaultEndpointsUseLocalhost()
    {
        foreach (Config::DEFAULTS['endpoints'] as $name => $url) {
            $this->assertContains('reporangler.localhost', $url, "Endpoint '$name' should use reporangler.localhost");
        }
    }

    public function testGetEndpointByName()
    {
        $endpoint = Config::getEndpoint('auth');
        $this->assertContains('auth.reporangler.localhost', $endpoint);
    }

    public function testGetEndpointReturnsAll()
    {
        $endpoints = Config::getEndpoint();
        $this->assertInternalType('array', $endpoints);
        $this->assertCount(5, $endpoints);
    }

    public function testSetAndGetToken()
    {
        Config::setToken('test-token-123');
        $this->assertEquals('test-token-123', Config::getToken());
    }

    public function testGetTokenReturnsNullWhenUnset()
    {
        $this->assertNull(Config::getToken());
    }

    public function testSetAndGetUserId()
    {
        Config::setUserId(42);
        $this->assertEquals(42, Config::getUserId());
    }
}
