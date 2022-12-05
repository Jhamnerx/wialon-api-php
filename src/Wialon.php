<?php

namespace Xint0\WialonPhp;

use Psr\Http\Client\ClientInterface;
use Xint0\WialonPhp\Factories\HttpClientFactory;

class Wialon
{
    private ClientInterface $httpClient;

    public function __construct(string $token, ?ClientInterface $client = null)
    {
        $this->initializeHttpClient($client);
    }

    public function httpClient(): ClientInterface
    {
        return $this->httpClient;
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
}