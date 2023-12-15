<?php

/*
 * xint0/wialon-php
 *
 * Wialon API client
 *
 * Copyright (c) 2023. Rogelio Jacinto
 */

declare(strict_types=1);

namespace Tests\Unit\Responses;

use GuzzleHttp\Psr7\Utils;
use Http\Client\Exception\TransferException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use Psr\Http\Message\ResponseInterface;
use Tests\Concerns\ProvidesServiceErrors;
use Tests\TestCase;
use Xint0\WialonPhp\Responses\GisIntelligentSearchItem;
use Xint0\WialonPhp\Responses\GisIntelligentSearchItems;
use Xint0\WialonPhp\Responses\GisIntelligentSearchResponse;

#[CoversClass(GisIntelligentSearchResponse::class)]
#[UsesClass(GisIntelligentSearchItem::class)]
#[UsesClass(GisIntelligentSearchItems::class)]
class GisIntelligentSearchResponseTest extends TestCase
{
    use ProvidesServiceErrors;

    public function test_new_instance_from_transfer_exception_returns_expected_values(): void
    {
        $exception = new TransferException('Could not send request.');
        $sut = new GisIntelligentSearchResponse($exception);
        $this->assertFalse($sut->isSuccess());
        $this->assertNull($sut->httpCode());
        $this->assertSame($exception, $sut->source());
        $this->assertNull($sut->serviceError());
        $this->assertNull($sut->data());
    }

    #[DataProvider('serviceErrorProvider')]
    public function test_new_instance_from_response_interface_with_service_error_returns_expected_values(string $responseBody, int $expectedCode): void
    {
        $stubResponse = $this->createStub(ResponseInterface::class);
        $stubResponse->method('getStatusCode')->willReturn(200);
        $stubResponse->method('getBody')->willReturn(Utils::streamFor($responseBody));
        $sut = new GisIntelligentSearchResponse($stubResponse);
        $this->assertFalse($sut->isSuccess());
        $this->assertSame(200, $sut->httpCode());
        $this->assertSame($stubResponse, $sut->source());
        $this->assertSame($expectedCode, $sut->serviceError());
        $this->assertNull($sut->data());
    }

    #[DataProvider('unexpectedHttpCodeProvider')]
    public function test_new_instance_from_response_interface_with_unsuccessful_http_code_returns_expected_values(int $code): void
    {
        $stubResponse = $this->createStub(ResponseInterface::class);
        $stubResponse->method('getStatusCode')->willReturn($code);
        $stubResponse->method('getBody')->willReturn(Utils::streamFor(''));
        $sut = new GisIntelligentSearchResponse($stubResponse);
        $this->assertFalse($sut->isSuccess());
        $this->assertSame($code, $sut->httpCode());
        $this->assertSame($stubResponse, $sut->source());
        $this->assertNull($sut->serviceError());
        $this->assertNull($sut->data());
    }

    public function test_new_instance_from_response_interface_with_success_http_code_and_result_returns_expected_values(): void
    {
        $stubResponse = $this->createStub(ResponseInterface::class);
        $stubResponse->method('getStatusCode')->willReturn(200);
        $stubResponse->method('getBody')->willReturn(Utils::streamFor($this->getFixtureContents('gis_intelligent_search_response.json')));
        $items = array_map(fn ($item) => new GisIntelligentSearchItem($item), json_decode($this->getFixtureContents('gis_intelligent_search_items.json'), true));
        $expectedData = new GisIntelligentSearchItems(...$items);
        $sut = new GisIntelligentSearchResponse($stubResponse);
        $this->assertTrue($sut->isSuccess());
        $this->assertSame(200, $sut->httpCode());
        $this->assertSame($stubResponse, $sut->source());
        $this->assertNull($sut->serviceError());
        $this->assertEquals($expectedData, $sut->data());
    }

    public function test_new_instance_from_response_interface_with_success_http_code_and_invalid_json_returns_expected_values(): void
    {
        $stubResponse = $this->createStub(ResponseInterface::class);
        $stubResponse->method('getStatusCode')->willReturn(200);
        $stubResponse->method('getBody')->willReturn(Utils::streamFor('[{'));
        $sut = new GisIntelligentSearchResponse($stubResponse);
        $this->assertFalse($sut->isSuccess());
        $this->assertSame(200, $sut->httpCode());
        $this->assertSame($stubResponse, $sut->source());
        $this->assertNull($sut->serviceError());
        $this->assertNull($sut->data());
    }
}
