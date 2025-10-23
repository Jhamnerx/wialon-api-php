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
class TokenUpdateTest extends TestCase
{
    public function test_creates_token_successfully(): void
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

            if (str_contains($requestBody, 'svc=' . urlencode('token/update'))) {
                $tokenUpdateResponse = json_encode([
                    'h' => 'new_token_hash_123456789012345678901234567890123456789012345678901234',
                    'app' => 'New Test App',
                    'at' => 0,
                    'ct' => time(),
                    'dur' => 0,
                    'fl' => 0x200,
                    'items' => [],
                    'p' => '{}'
                ]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($tokenUpdateResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $result = $sut->tokenUpdate(
            callMode: 'create',
            app: 'New Test App',
            at: 0,
            dur: 0,
            fl: 0x200,
            p: '{}'
        );

        $requests = $mockClient->getRequests();
        $this->assertCount(2, $requests); // login, token/update

        // Verificar que la respuesta tiene la estructura esperada
        $this->assertArrayHasKey('h', $result);
        $this->assertArrayHasKey('app', $result);
        $this->assertEquals('New Test App', $result['app']);
    }

    public function test_updates_token_successfully(): void
    {
        $baseUri = 'https://hosting.wialon.us';
        $token = '156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107';
        $tokenHash = 'existing_token_hash_1234567890123456789012345678901234567890123456789012';
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $loginResponseBody = $this->getFixtureContents('login_response.json');

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loginResponseBody, $tokenHash) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('token/update'))) {
                $tokenUpdateResponse = json_encode([
                    'h' => $tokenHash,
                    'app' => 'Updated App Name',
                    'at' => 1634567890,
                    'ct' => 1634567800,
                    'dur' => 7200,
                    'fl' => 0x400,
                    'items' => [123],
                    'p' => '{"updated":"true"}'
                ]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($tokenUpdateResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $result = $sut->tokenUpdate(
            callMode: 'update',
            h: $tokenHash,
            app: 'Updated App Name',
            at: 1634567890,
            dur: 7200,
            fl: 0x400,
            p: '{"updated":"true"}',
            items: [123]
        );

        $this->assertEquals($tokenHash, $result['h']);
        $this->assertEquals('Updated App Name', $result['app']);
        $this->assertEquals(7200, $result['dur']);
    }

    public function test_deletes_token_successfully(): void
    {
        $baseUri = 'https://hosting.wialon.us';
        $token = '156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107';
        $tokenHash = 'token_to_delete_12345678901234567890123456789012345678901234567890';
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $loginResponseBody = $this->getFixtureContents('login_response.json');

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loginResponseBody) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('token/update'))) {
                $tokenUpdateResponse = json_encode([]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($tokenUpdateResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $result = $sut->tokenUpdate(
            callMode: 'delete',
            h: $tokenHash
        );

        $this->assertIsArray($result);
    }

    public function test_deletes_all_tokens(): void
    {
        $baseUri = 'https://hosting.wialon.us';
        $token = '156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107';
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $loginResponseBody = $this->getFixtureContents('login_response.json');

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loginResponseBody) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('token/update'))) {
                $tokenUpdateResponse = json_encode([]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($tokenUpdateResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $result = $sut->tokenUpdate(
            callMode: 'delete',
            deleteAll: true
        );

        $this->assertIsArray($result);
    }

    public function test_throws_exception_when_session_not_active(): void
    {
        $this->expectException(WialonException::class);
        $this->expectExceptionMessage('El cliente no tiene ID de sesión');

        $mockClient = new Client();
        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->tokenUpdate('create', app: 'Test', at: 0, dur: 0, fl: 0x200, p: '{}');
    }
}
