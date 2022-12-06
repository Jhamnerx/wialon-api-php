<?php

namespace Xint0\WialonPhp;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\ResponseInterface;
use Xint0\WialonPhp\Factories\HttpClientFactory;
use Xint0\WialonPhp\Factories\RequestFactory;

class Wialon
{
    private ClientInterface $httpClient;

    private RequestFactory $requestFactory;

    private ?string $sessionId = null;

    public function __construct(?string $baseUri = null, ?ClientInterface $client = null)
    {
        $this->initializeHttpClient($client);
        $this->initializeRequestFactory($baseUri);
    }

    public function httpClient(): ClientInterface
    {
        return $this->httpClient;
    }

    public function login(string $token): bool
    {
        $response = $this->httpClient->sendRequest($this->requestFactory->makeLoginRequest($token));
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        $this->parseLoginResponse($response);
        return $this->sessionId !== null;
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

    private function parseLoginResponse(ResponseInterface $response): void
    {
        $body = (string)$response->getBody();
        $data = json_decode($body, true);
        $this->sessionId = $data['eid'];
    }
}