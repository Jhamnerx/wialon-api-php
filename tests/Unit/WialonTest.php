<?php

declare(strict_types=1);

namespace Tests\Unit;

use GuzzleHttp\Psr7\Utils;
use Http\Discovery\ClassDiscovery;
use Http\Discovery\Strategy\MockClientStrategy;
use Http\Message\RequestMatcher\RequestMatcher;
use Http\Mock\Client;
use PHPUnit\Framework\Assert;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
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
        $sut = new Wialon();
        Assert::assertNotNull($sut);
    }

    public function test_creates_default_http_client_when_not_specified(): void
    {
        $sut = new Wialon();
        $actual = $sut->httpClient();
        Assert::assertInstanceOf(ClientInterface::class, $actual);
    }

    public function test_uses_http_client_when_specified(): void
    {
        $httpClient = new Client();
        $sut = new Wialon(null, $httpClient);
        $this->assertSame($httpClient, $sut->httpClient());
    }

    public function test_makes_expected_request_on_login(): void
    {
        $baseUri = 'https://track.agilogistics.net/';
        $token = 'test_token';
        $mockClient = new Client();
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'track.agilogistics.net', 'POST', 'https');
        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($token) {
            $expectedBody = 'svc=' . urlencode('token/login') .
                '&params=' . urlencode(json_encode(compact('token')));
            $this->assertSame($expectedBody, (string)$request->getBody());
            $mockResponse = $this->createMock(ResponseInterface::class);
            $mockResponse->expects($this->atLeastOnce())
                ->method('getBody')
                ->willReturn(Utils::streamFor($this->getFixtureContents('login_response.json')));
            $mockResponse->expects($this->atLeastOnce())
                ->method('getStatusCode')
                ->willReturn(200);
            return $mockResponse;
        });
        $mockClient->setDefaultException(new \Exception('Unexpected request!'));
        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);
        $this->assertCount(1, $mockClient->getRequests());
    }

    public function test_has_session_id_after_successful_login(): void
    {
        $baseUri = 'https://track.agilogistics.net/';
        $token = 'test_token';
        $responseContents = $this->getFixtureContents('login_response.json');
        $expectedSessionId = json_decode($responseContents, true)['eid'];
        $mockClient = new Client();
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'track.agilogistics.net', 'POST', 'https');
        $mockClient->on($requestMatcher, function () {
            $stubResponse = $this->createStub(ResponseInterface::class);
            $stubResponse->method('getBody')
                ->willReturn(Utils::streamFor($this->getFixtureContents('login_response.json')));
            $stubResponse->method('getStatusCode')
                ->willReturn(200);
            return $stubResponse;
        });
        $mockClient->setDefaultException(new \Exception('Unexpected request!'));
        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);
        $this->assertSame($expectedSessionId, $sut->sessionId());
    }

    public function test_makes_expected_request_on_logout(): void
    {
        $baseUri = 'https://track.agilogistics.net';
        $mockClient = new Client();
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'track.agilogistics.net', 'POST', 'https');

        $mockClient->on($requestMatcher, function (RequestInterface $request) {
            $loginResponseBody = $this->getFixtureContents('login_response.json');
            $session_id = json_decode($loginResponseBody, true)['eid'];
            $requestBody = (string)$request->getBody();
            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            $expectedBody = 'svc=' . urlencode('core/logout') .
                '&params=' . urlencode('{}') .
                '&sid=' . urlencode($session_id);
            $this->assertSame($expectedBody, $requestBody);
            $stubResponse = $this->createStub(ResponseInterface::class);
            $stubResponse->method('getBody')->willReturn(Utils::streamFor('{"error":0}'));
            $stubResponse->method('getStatusCode')->willReturn(200);
            return $stubResponse;
        });
        $mockClient->setDefaultException(new \Exception('Unexpected request!'));

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login('test_token');
        $sut->logout();
    }

    public function test_logout_throws_exception_when_session_id_is_null(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new \Exception('Unexpected request!'));
        $sut = new Wialon('https://track.agilogistics.net', $mockClient);

        $this->expectException('\\Xint0\\WialonPhp\\WialonException');
        $this->expectExceptionMessage('Client does not have session ID.');
        $sut->logout();
    }

    public function test_makes_expected_requeset_on_get_locations(): void
    {
        $baseUri = 'https://track.agilogistics.net';
        $token = 'test_token';
        $mockClient = new Client();
        $loginRequestMatcher = new RequestMatcher('wialon/ajax.html', 'track.agilogistics.net', 'POST', 'https');
        $mockClient->on($loginRequestMatcher, function (RequestInterface $request) {
            $stubResponse = $this->createStub(ResponseInterface::class);
            $stubResponse->method('getBody')
                ->willReturn(Utils::streamFor($this->getFixtureContents('login_response.json')));
            $stubResponse->method('getStatusCode')->willReturn(200);
            return $stubResponse;
        });
        $gisGeocodeRequestMatcher = new RequestMatcher('gis_geocode', 'track.agilogistics.net', 'POST', 'https');
        $mockClient->on($gisGeocodeRequestMatcher, function (RequestInterface $request) {
            $expectedBody = 'coords=' . urlencode('[{"lon":-111.004287,"lat":30.6141861}]') .
                '&flags=876609536&uid=5794';
            $this->assertSame($expectedBody, (string)$request->getBody());
            $stubResponse = $this->createStub(ResponseInterface::class);
            $stubResponse->method('getBody')->willReturn(Utils::streamFor('["Magdalena, Sonora, Mexico"]'));
            $stubResponse->method('getStatusCode')->willReturn(200);
            return $stubResponse;
        });
        $mockClient->setDefaultException(new \Exception('Unexpected request!'));
        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);
        $sut->getLocations(-111.004287, 30.6141861, '32100');
    }
}
