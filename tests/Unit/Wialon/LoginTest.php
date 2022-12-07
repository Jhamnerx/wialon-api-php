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
use Throwable;
use Xint0\WialonPhp\Wialon;
use Tests\TestCase;
use Xint0\WialonPhp\WialonException;

/**
 * @covers \Xint0\WialonPhp\Wialon::login
 */
class LoginTest extends TestCase
{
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

    public function serviceErrorProvider(): array
    {
        return [
            'Invalid session' => [
                'responseContents' => '{"error":1}',
                'expectedCode' => 1,
                'expectedMessage' => 'Service error: Invalid session.',
            ],
            'Invalid service name' => [
                'responseContents' => '{"error":2}',
                'expectedCode' => 2,
                'expectedMessage' => 'Service error: Invalid service name.',
            ],
            'Invalid result' => [
                'responseContents' => '{"error":3}',
                'expectedCode' => 3,
                'expectedMessage' => 'Service error: Invalid result.',
            ],
            'Invalid input' => [
                'responseContents' => '{"error":4}',
                'expectedCode' => 4,
                'expectedMessage' => 'Service error: Invalid input.',
            ],
            'Error performing request' => [
                'responseContents' => '{"error":5}',
                'expectedCode' => 5,
                'expectedMessage' => 'Service error: Error performing request.',
            ],
            'Unknown error' => [
                'responseContents' => '{"error":6}',
                'expectedCode' => 6,
                'expectedMessage' => 'Service error: Unknown error.',
            ],
            'Access denied' => [
                'responseContents' => '{"error":7}',
                'expectedCode' => 7,
                'expectedMessage' => 'Service error: Access denied.',
            ],
            'Invalid user name or password' => [
                'responseContents' => '{"error":8}',
                'expectedCode' => 8,
                'expectedMessage' => 'Service error: Invalid user name or password.',
            ],
            'Authorization server is unavailable' => [
                'responseContents' => '{"error":9}',
                'expectedCode' => 9,
                'expectedMessage' => 'Service error: Authorization server is unavailable.',
            ],
            'Reached limit of concurrent requests.' => [
                'responseContents' => '{"error":10}',
                'expectedCode' => 10,
                'expectedMessage' => 'Service error: Reached limit of concurrent requests.',
            ],
            'Password reset error' => [
                'responseContents' => '{"error":11}',
                'expectedCode' => 11,
                'expectedMessage' => 'Service error: Password reset error.',
            ],
            'Billing error' => [
                'responseContents' => '{"error":14}',
                'expectedCode' => 14,
                'expectedMessage' => 'Service error: Billing error.',
            ],
            'No messages for selected interval' => [
                'responseContents' => '{"error":1001}',
                'expectedCode' => 1001,
                'expectedMessage' => 'Service error: No messages for selected interval.',
            ],
            'Item already exists or cannot be created' => [
                'responseContents' => '{"error":1002}',
                'expectedCode' => 1002,
                'expectedMessage' => 'Service error: Item with same properties already exists or cannot be created according to billing restrictions.',
            ],
            'Only one request is allowed at the moment' => [
                'responseContents' => '{"error":1003}',
                'expectedCode' => 1003,
                'expectedMessage' => 'Service error: Only one request is allowed at the moment.',
            ],
            'Limit of messages has been exceeded' => [
                'responseContents' => '{"error":1004}',
                'expectedCode' => 1004,
                'expectedMessage' => 'Service error: Limit of messages has been exceeded.',
            ],
            'Execution time has exceeded the limit.' => [
                'responseContents' => '{"error":1005}',
                'expectedCode' => 1005,
                'expectedMessage' => 'Service error: Execution time has exceeded the limit.',
            ],
            'Exceeding the limit of attempts to enter a two-factor authorization code' => [
                'responseContents' => '{"error":1006}',
                'expectedCode' => 1006,
                'expectedMessage' => 'Service error: Exceeding the limit of attempts to enter a two-factor authorization code.',
            ],
            'Your IP has changed or session has expired' => [
                'responseContents' => '{"error":1011}',
                'expectedCode' => 1011,
                'expectedMessage' => 'Service error: Your IP has changed or session has expired.',
            ],
            'Not possible to transfer unit to this account' => [
                'responseContents' => '{"error":2006}',
                'expectedCode' => 2006,
                'expectedMessage' => 'Service error: Not possible to transfer unit to this account.',
            ],
            'User does not have access to unit (due to transferring to new account)' => [
                'responseContents' => '{"error":2008}',
                'expectedCode' => 2008,
                'expectedMessage' => 'Service error: User does not have access to unit (due to transferring to new account).',
            ],
            'Selected user is a creator for some system objects, thus cannot be bound to new account' => [
                'responseContents' => '{"error":2014}',
                'expectedCode' => 2014,
                'expectedMessage' => 'Service error: Selected user is a creator for some system objects, thus cannot be bound to new account.',
            ],
            'Cannot delete sensor because it is used in another sensor or advanced properties of unit' => [
                'responseContents' => '{"error":2015}',
                'expectedCode' => 2015,
                'expectedMessage' => 'Service error: Cannot delete sensor because it is used in another sensor or advanced properties of unit.',
            ],
            'Unknown error code' => [
                'responseContents' => '{"error":9999}',
                'expectedCode' => 9999,
                'expectedMessage' => 'Service error: Unknown service error code 9999',
            ],
        ];
    }

    /** @dataProvider serviceErrorProvider */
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
