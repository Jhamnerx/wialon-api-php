<?php

/**
 * xint0/wialon-php
 *
 * Wialon API client.
 *
 * @author Rogelio Jacinto
 * @copyright 2022 Rogelio Jacinto
 * @license https://gitlab.com/xint0-open-source/wialon-php/-/blob/main/LICENSE MIT License
 */

declare(strict_types=1);

namespace Xint0\WialonPhp;

use Http\Client\Exception\TransferException;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Xint0\WialonPhp\Factories\HttpClientFactory;
use Xint0\WialonPhp\Factories\RequestFactory;

class Wialon
{
    private ClientInterface $httpClient;

    private RequestFactory $requestFactory;

    private ?string $sessionId = null;
    private ?array $user = null;

    public function __construct(?string $baseUri = null, ?ClientInterface $client = null)
    {
        $this->initializeHttpClient($client);
        $this->initializeRequestFactory($baseUri);
    }

    public function getLocations(float $longitude, float $latitude, string $format = '54321'): array
    {
        $this->validateSession();
        $params = [
            'coords' => [
                ['lon' => $longitude, 'lat' => $latitude],
            ],
            'flags' => $this->getFlagsFromGetLocationsFormatString($format),
            'uid' => $this->user['id'],
        ];
        $response = $this->sendRequest($this->requestFactory->makeGisGeocodeRequest($params));
        return $this->parseGetLocationsResponse($response);
    }

    public function httpClient(): ClientInterface
    {
        return $this->httpClient;
    }

    /**
     * Login to Wialon service.
     *
     * Returns `true` on success; `false` when service request fails.
     *
     * @param string $token
     * @return bool
     *
     * @throws WialonException When service returns error, or cannot connect to service.
     */
    public function login(string $token): bool
    {
        $response = $this->sendRequest($this->requestFactory->makeLoginRequest($token));
        $this->parseLoginResponse($response);
        return $this->sessionId !== null;
    }

    public function logout(): void
    {
        $this->validateSession();
        $response = $this->sendRequest($this->requestFactory->makeLogoutRequest($this->sessionId));
        $this->parseLogoutResponse($response);
    }

    public function sessionId(): ?string
    {
        return $this->sessionId;
    }

    public function unitByName(string $name): array
    {
        $this->validateSession();
        $params = [
            'spec' => [
                'itemsType' => 'avl_unit',
                'propName' => 'sys_name',
                'propValueMask' => $name,
                'sortType' => '',
                'propType' => '',
                'or_logic' => false,
            ],
            'force' => 1,
            'flags' => 0x411,
            'from' => 0,
            'to' => 0,
        ];
        $response = $this->sendRequest($this->requestFactory->makeSearchItemsRequest($params, $this->sessionId));
        return $this->parseUnitByNameResponse($response);
    }

    private function sendRequest(RequestInterface $request): ResponseInterface
    {
        try {
            return $this->httpClient->sendRequest($request);
        } catch (TransferException $exception) {
            throw WialonException::fromTransferException($exception);
        }
    }

    private function getFlagsFromGetLocationsFormatString(string $format): int
    {
        $normalizedFormat = substr($format . '00000', 0, 5);
        $f = 0;
        for ($i = 0; $i < 5; $i++) {
            $f <<= 3;
            $f += intval(substr($normalizedFormat, $i, 1));
        }
        return $f << 16;
    }

    private function initializeHttpClient(?ClientInterface $client = null): void
    {
        if ($client instanceof ClientInterface) {
            $this->httpClient = $client;
            return;
        }

        $factory = new HttpClientFactory();
        $this->httpClient = $factory->make();
    }

    private function initializeRequestFactory(?string $baseUri = null): void
    {
        $this->requestFactory = new RequestFactory($baseUri);
    }

    /**
     * Verifies session ID is valid.
     *
     * @return void
     * @throws WialonException When session ID is `null`.
     */
    private function validateSession(): void
    {
        if ($this->sessionId === null) {
            throw WialonException::noSessionException();
        }
    }

    private function validateResponseStatusCode(int $http_status_code): void
    {
        if ($http_status_code >= 400 and $http_status_code < 500) {
            throw WialonException::clientErrorHttpCode($http_status_code);
        }

        if ($http_status_code >= 500 and $http_status_code < 600) {
            throw WialonException::serverErrorHttpCode($http_status_code);
        }

        if ($http_status_code !== 200) {
            throw WialonException::unexpectedHttpCode($http_status_code);
        }
    }

    /**
     * Validates if response data contains error code.
     *
     * @param array $data
     * @return void
     *
     * @throws WialonException When response data contains error code.
     */
    private function validateResponseError(array $data): void
    {
        $error_code = array_key_exists('error', $data) ? intval($data['error']) : 0;
        if ($error_code !== 0) {
            throw WialonException::serviceError($error_code);
        }
    }

    private function parseGetLocationsResponse(ResponseInterface $response): array
    {
        $this->validateResponseStatusCode($response->getStatusCode());
        $data = json_decode((string)$response->getBody(), true);
        $this->validateResponseError($data);
        return $data;
    }

    /**
     * @param ResponseInterface $response
     * @return void
     * @throws WialonException When response has error code.
     */
    private function parseLoginResponse(ResponseInterface $response): void
    {
        $this->validateResponseStatusCode($response->getStatusCode());
        $data = json_decode((string)$response->getBody(), true);
        $this->validateResponseError($data);
        $this->sessionId = $data['eid'];
        $this->user = $data['user'];
    }

    /**
     * @param ResponseInterface $response
     * @return void
     * @throws WialonException When response contains error code.
     */
    private function parseLogoutResponse(ResponseInterface $response): void
    {
        $this->validateResponseStatusCode($response->getStatusCode());
        $data = json_decode((string)$response->getBody(), true);
        $this->validateResponseError($data);
        if (array_key_exists('error', $data) && $data['error'] === 0) {
            $this->sessionId = null;
            $this->user = null;
        }
    }

    private function parseUnitByNameResponse(ResponseInterface $response): array
    {
        $this->validateResponseStatusCode($response->getStatusCode());
        $data = json_decode((string)$response->getBody(), true);
        $this->validateResponseError($data);
        return $data;
    }
}