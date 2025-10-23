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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\UsesClass;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tests\Concerns\ProvidesServiceErrors;
use Tests\TestCase;
use Throwable;
use Jhamnerx\WialonApiPhp\Factories\RequestFactory;
use Jhamnerx\WialonApiPhp\Wialon;
use Jhamnerx\WialonApiPhp\WialonException;

#[CoversClass(Wialon::class)]
#[UsesClass(RequestFactory::class)]
#[UsesClass(WialonException::class)]
class LoadIntervalTest extends TestCase
{
    use ProvidesServiceErrors;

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

            if (str_contains($requestBody, 'svc=' . urlencode('messages/load_interval'))) {
                $loadIntervalResponse = json_encode([
                    'count' => 2,
                    'messages' => [
                        [
                            't' => 1426233861,
                            'f' => 7,
                            'tp' => 'ud',
                            'pos' => [
                                'y' => 53.84541,
                                'x' => 27.4470783333,
                                'z' => 0,
                                's' => 25,
                                'c' => 285,
                                'sc' => 255
                            ],
                            'i' => 0,
                            'o' => 0,
                            'p' => [
                                'adc1' => 0,
                                'pre2' => 123
                            ]
                        ]
                    ]
                ]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loadIntervalResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $itemId = 12345;
        $timeFrom = 1426233800;
        $timeTo = 1426234800;

        $sut->loadInterval($itemId, $timeFrom, $timeTo);

        $requests = $mockClient->getRequests();
        $this->assertCount(2, $requests);
        $loadIntervalRequest = $requests[1];

        $expectedBody = 'svc=' . urlencode('messages/load_interval') .
            '&params=' . urlencode(json_encode([
                'itemId' => $itemId,
                'timeFrom' => $timeFrom,
                'timeTo' => $timeTo,
                'flags' => 1,
                'flagsMask' => 65281,
                'loadCount' => 0xffffffff,
            ])) .
            '&sid=' . urlencode($session_id);
        $this->assertSame($expectedBody, (string)$loadIntervalRequest->getBody());
    }

    public function test_throws_wialon_exception_when_session_id_is_null(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);

        $this->expectException(WialonException::class);
        $this->expectExceptionMessage('El cliente no tiene ID de sesión.');
        $this->expectExceptionCode(9001);

        $sut->loadInterval(12345, 1426233800, 1426234800);
    }

    public function test_returns_expected_value_on_success(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');

        $loadIntervalResponse = [
            'count' => 2,
            'messages' => [
                [
                    't' => 1426233861,
                    'f' => 7,
                    'tp' => 'ud',
                    'pos' => [
                        'y' => 53.84541,
                        'x' => 27.4470783333,
                        'z' => 0,
                        's' => 25,
                        'c' => 285,
                        'sc' => 255
                    ],
                    'i' => 0,
                    'o' => 0,
                    'p' => [
                        'adc1' => 0,
                        'pre2' => 123
                    ]
                ]
            ]
        ];

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loadIntervalResponse) {
            $requestBody = (string)$request->getBody();
            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $loginResponseBody = $this->getFixtureContents('login_response.json');
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('messages/load_interval'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor(json_encode($loadIntervalResponse)));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->login('156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107');

        $actual = $sut->loadInterval(12345, 1426233800, 1426234800);

        $this->assertSame($loadIntervalResponse, $actual);
    }

    #[DataProvider('serviceErrorProvider')]
    public function test_throws_wialon_exception_on_error_response(string $responseContents, int $expectedCode, string $expectedMessage): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected exception'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($responseContents) {
            $requestBody = (string)$request->getBody();
            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $loginResponseBody = $this->getFixtureContents('login_response.json');
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('messages/load_interval'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($responseContents));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $this->expectException(WialonException::class);
        $this->expectExceptionMessage($expectedMessage);
        $this->expectExceptionCode($expectedCode);

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->login('156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107');
        $sut->loadInterval(12345, 1426233800, 1426234800);
    }
}
