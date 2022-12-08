<?php

namespace Tests\Unit\Wialon;

use Exception;
use GuzzleHttp\Psr7\Utils;
use Http\Client\Exception\NetworkException;
use Http\Client\Exception\RequestException;
use Http\Client\Exception\TransferException;
use Http\Message\RequestMatcher\RequestMatcher;
use Http\Mock\Client;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tests\Concerns\ProvidesServiceErrors;
use Throwable;
use Xint0\WialonPhp\Wialon;
use Tests\TestCase;
use Xint0\WialonPhp\WialonException;

/**
 * @covers \Xint0\WialonPhp\Wialon::login
 */
class LoginTest extends TestCase
{
    use ProvidesServiceErrors;

    /**
     * @uses \Xint0\WialonPhp\Factories\RequestFactory
     * @uses \Xint0\WialonPhp\Wialon
     */
    public function test_makes_expected_request(): void
    {
        $baseUri = 'https://track.agilogistics.net/';
        $token = 'test_token';
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request!'));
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
        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);
        $this->assertCount(1, $mockClient->getRequests());
    }

    /**
     * @uses \Xint0\WialonPhp\Factories\RequestFactory
     * @uses \Xint0\WialonPhp\Wialon
     */
    public function test_sets_session_id_on_success(): void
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
        $mockClient->setDefaultException(new Exception('Unexpected request!'));
        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);
        $this->assertSame($expectedSessionId, $sut->sessionId());
    }

    /**
     * @dataProvider serviceErrorProvider
     * @uses \Xint0\WialonPhp\Factories\RequestFactory
     * @uses \Xint0\WialonPhp\Wialon
     * @covers \Xint0\WialonPhp\WialonException::serviceError
     */
    public function test_throws_wialon_exception_on_error_response(string $responseContents, int $expectedCode, string $expectedMessage): void
    {
        $baseUri = 'https://track.agilogistics.net/';
        $token = 'test_token';
        $mockClient = new Client();
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'track.agilogistics.net', 'POST', 'https');
        $mockClient->on($requestMatcher, function () use ($responseContents) {
            $stubResponse = $this->createStub(ResponseInterface::class);
            $stubResponse->method('getBody')
                ->willReturn(Utils::streamFor($responseContents));
            $stubResponse->method('getStatusCode')
                ->willReturn(200);
            return $stubResponse;
        });
        $mockClient->setDefaultException(new Exception('Unexpected request!'));

        $this->expectException(WialonException::class);
        $this->expectExceptionCode($expectedCode);
        $this->expectExceptionMessage($expectedMessage);

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);
    }

    /**
     * @uses \Xint0\WialonPhp\Factories\RequestFactory
     * @uses \Xint0\WialonPhp\Wialon
     * @covers \Xint0\WialonPhp\WialonException::fromTransferException
     */
    public function test_throws_expected_wialon_exception_when_transfer_exception_is_thrown(): void
    {
        $baseUri = 'https://track.agilogistics.net';
        $mockClient = new Client();
        $previousException = new TransferException('Could not send request.');
        $mockClient->setDefaultException($previousException);

        $sut = new Wialon($baseUri, $mockClient);
        try {
            $sut->login('test_token');
        } catch (WialonException $exception) {
            $this->assertSame('Service request failed.', $exception->getMessage());
            $this->assertSame(9000, $exception->getCode());
            $this->assertSame($previousException, $exception->getPrevious());
        } catch (Throwable $exception) {
            $exceptionClass = get_class($exception);
            $this->fail("Unexpected exception [$exceptionClass]: {$exception->getMessage()}");
        }
    }

    /**
     * @uses \Xint0\WialonPhp\Factories\RequestFactory
     * @uses \Xint0\WialonPhp\Wialon
     * @covers \Xint0\WialonPhp\WialonException::fromTransferException
     */
    public function test_throws_expected_wialon_exception_when_request_exception_is_thrown(): void
    {
        $baseUri = 'https://track.agilogistics.net';
        $mockClient = new Client();
        $requestMatcher = new RequestMatcher(null, 'track.agilogistics.net');
        $mockClient->on($requestMatcher, function (RequestInterface $request) {
            throw new RequestException('Invalid request', $request);
        });

        $sut = new Wialon($baseUri, $mockClient);
        try {
            $sut->login('test_token');
        } catch (WialonException $exception) {
            $this->assertSame('Service request failed.', $exception->getMessage());
            $this->assertSame(9000, $exception->getCode());
            $this->assertInstanceOf(RequestException::class, $exception->getPrevious());
            $this->assertSame('Invalid request', $exception->getPrevious()->getMessage());
        } catch (Throwable $exception) {
            $exceptionClass = get_class($exception);
            $this->fail("Unexpected exception [$exceptionClass]: {$exception->getMessage()}");
        }
    }

    /**
     * @uses \Xint0\WialonPhp\Factories\RequestFactory
     * @uses \Xint0\WialonPhp\Wialon
     * @covers \Xint0\WialonPhp\WialonException::fromTransferException
     */
    public function test_throws_expected_wialon_exception_when_network_exception_is_thrown(): void
    {
        $baseUri = 'https://track.agilogistics.net';
        $mockClient = new Client();
        $requestMatcher = new RequestMatcher(null, 'track.agilogistics.net');
        $mockClient->on($requestMatcher, function (RequestInterface $request) {
            throw new NetworkException('Network failure', $request);
        });

        $sut = new Wialon($baseUri, $mockClient);
        try {
            $sut->login('test_token');
        } catch (WialonException $exception) {
            $this->assertSame('Service request failed.', $exception->getMessage());
            $this->assertSame(9000, $exception->getCode());
            $this->assertInstanceOf(NetworkException::class, $exception->getPrevious());
            $this->assertSame('Network failure', $exception->getPrevious()->getMessage());
        } catch (Throwable $exception) {
            $exceptionClass = get_class($exception);
            $this->fail("Unexpected exception [$exceptionClass]: {$exception->getMessage()}");
        }
    }
}
