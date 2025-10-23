<?php

/**
 * xint0/wialon-php
 *
 * Cliente API de Wialon.
 *
 * @author Rogelio Jacinto
 * @copyright 2023 Rogelio Jacinto
 * @license https://gitlab.com/xint0-open-source/wialon-php/-/blob/main/LICENSE MIT License
 */

namespace Tests\Unit\Wialon;

use Exception;
use GuzzleHttp\Psr7\Utils;
use Http\Message\RequestMatcher\RequestMatcher;
use Http\Mock\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tests\TestCase;
use Jhamnerx\WialonApiPhp\Factories\RequestFactory;
use Jhamnerx\WialonApiPhp\Wialon;
use Jhamnerx\WialonApiPhp\WialonException;

#[CoversClass(Wialon::class)]
#[UsesClass(RequestFactory::class)]
#[UsesClass(WialonException::class)]
class UnloadTest extends TestCase
{
    public function test_makes_expected_request(): void
    {
        $baseUri = 'https://hosting.wialon.us';
        $token = '156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107';
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $loginResponseBody = $this->getFixtureContents('login_response.json');
        $session_id = json_decode($loginResponseBody, true)['eid'];

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loginResponseBody) {
            $requestBody = (string)$request->getBody();
            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('messages/unload'))) {
                $unloadResponse = json_encode(1);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($unloadResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $sut->unload();

        $requests = $mockClient->getRequests();
        $this->assertCount(2, $requests);
        $unloadRequest = $requests[1];

        $expectedBody = 'svc=' . urlencode('messages/unload') .
            '&params=' . urlencode('{}') .
            '&sid=' . urlencode($session_id);
        $this->assertSame($expectedBody, (string)$unloadRequest->getBody());
    }

    public function test_returns_expected_value_on_success(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');

        $unloadResponse = 1;

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($unloadResponse) {
            $requestBody = (string)$request->getBody();
            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $loginResponseBody = $this->getFixtureContents('login_response.json');
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('messages/unload'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor(json_encode($unloadResponse)));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->login('156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107');

        $actual = $sut->unload();

        $this->assertSame($unloadResponse, $actual);
    }
}
