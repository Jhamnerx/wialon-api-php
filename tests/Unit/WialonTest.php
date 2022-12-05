<?php

declare(strict_types=1);

namespace Tests\Unit;

use Http\Discovery\ClassDiscovery;
use Http\Discovery\Strategy\MockClientStrategy;
use Http\Mock\Client;
use PHPUnit\Framework\Assert;
use Psr\Http\Client\ClientInterface;
use Xint0\WialonPhp\Wialon;
use Tests\TestCase;

/** @covers \Xint0\WialonPhp\Wialon */
class WialonTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        ClassDiscovery::prependStrategy(MockClientStrategy::class);
    }

    public function test_create_instance(): void
    {
        $sut = new Wialon('test');
        Assert::assertNotNull($sut);
    }

    public function test_creates_default_http_client_when_not_specified(): void
    {
        $sut = new Wialon('test');
        $actual = $sut->httpClient();
        Assert::assertInstanceOf(ClientInterface::class, $actual);
    }

    public function test_uses_http_client_when_specified(): void
    {
        $httpClient = new Client();
        $sut = new Wialon('test', $httpClient);
        $this->assertSame($httpClient, $sut->httpClient());
    }
}
