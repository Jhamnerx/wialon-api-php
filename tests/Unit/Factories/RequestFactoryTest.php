<?php

namespace Tests\Unit\Factories;

use Xint0\WialonPhp\Factories\RequestFactory;
use Tests\TestCase;

/** @covers \Xint0\WialonPhp\Factories\RequestFactory */
class RequestFactoryTest extends TestCase
{
    public function test_can_create_instance_without_base_uri(): void
    {
        $sut = new RequestFactory();
        $this->assertInstanceOf(RequestFactory::class, $sut);
    }

    public function test_new_instance_has_expected_default_base_uri(): void
    {
        $expected = 'https://hst-api.wialon.com/wialon/ajax.html';
        $sut = new RequestFactory();
        $this->assertSame($expected, $sut->baseUri());
    }

    public function test_new_instance_has_expected_custom_base_uri(): void
    {
        $expected = 'https://track.agilogistics.net';
        $sut = new RequestFactory($expected);
        $this->assertSame($expected, $sut->baseUri());
    }
}
