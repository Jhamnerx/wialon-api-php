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
class TokenListTest extends TestCase
{
    public function test_makes_expected_request_without_user_id(): void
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

            if (str_contains($requestBody, 'svc=' . urlencode('token/list'))) {
                $tokenListResponse = json_encode([
                    [
                        'h' => 'test_token_hash_12345',
                        'app' => 'Test App',
                        'at' => 1634567890,
                        'ct' => 1634567890,
                        'dur' => 0,
                        'fl' => 0x200,
                        'items' => [],
                        'p' => '{}'
                    ]
                ]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($tokenListResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $sut->tokenList();

        $requests = $mockClient->getRequests();
        $this->assertCount(2, $requests); // login, token/list

        // Verificar request de token/list
        $tokenListRequest = $requests[1];
        $expectedBody = 'svc=' . urlencode('token/list') .
            '&params=' . urlencode(json_encode([])) .
            '&sid=' . urlencode($session_id);
        $this->assertSame($expectedBody, (string)$tokenListRequest->getBody());
    }

    public function test_makes_expected_request_with_user_id(): void
    {
        $baseUri = 'https://hosting.wialon.us';
        $token = '156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107';
        $userId = 12345;
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $loginResponseBody = $this->getFixtureContents('login_response.json');
        $session_id = json_decode($loginResponseBody, true)['eid'];

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loginResponseBody, $userId) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('token/list'))) {
                $tokenListResponse = json_encode([]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($tokenListResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $sut->tokenList($userId);

        $requests = $mockClient->getRequests();
        $this->assertCount(2, $requests);

        // Verificar que el userId está en el request
        $tokenListRequest = $requests[1];
        $expectedBody = 'svc=' . urlencode('token/list') .
            '&params=' . urlencode(json_encode(['userId' => $userId])) .
            '&sid=' . urlencode($session_id);
        $this->assertSame($expectedBody, (string)$tokenListRequest->getBody());
    }
    public function test_returns_expected_value_on_success(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');

        $mockClient->on($requestMatcher, function (RequestInterface $request) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $loginResponseBody = $this->getFixtureContents('login_response.json');
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('token/list'))) {
                $tokenListResponse = [
                    [
                        'h' => 'test_token_hash_12345678901234567890123456789012345678901234567890123456',
                        'app' => 'Test Application',
                        'at' => 1634567890,
                        'ct' => 1634567800,
                        'dur' => 3600,
                        'fl' => 0x200,
                        'items' => [123, 456],
                        'p' => '{"param1":"value1"}'
                    ]
                ];
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor(json_encode($tokenListResponse)));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->login('156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107');

        $actual = $sut->tokenList();

        $this->assertIsArray($actual);
        $this->assertCount(1, $actual);
        $this->assertEquals('test_token_hash_12345678901234567890123456789012345678901234567890123456', $actual[0]['h']);
        $this->assertEquals('Test Application', $actual[0]['app']);
        $this->assertEquals(1634567890, $actual[0]['at']);
        $this->assertEquals(3600, $actual[0]['dur']);
    }

    public function test_throws_exception_when_session_not_active(): void
    {
        $this->expectException(WialonException::class);
        $this->expectExceptionMessage('El cliente no tiene ID de sesión');

        $mockClient = new Client();
        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->tokenList();
    }
}
