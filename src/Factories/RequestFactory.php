<?php

declare(strict_types=1);

namespace Xint0\WialonPhp\Factories;

use Http\Discovery\Psr17FactoryDiscovery;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

class RequestFactory
{
    private const DEFAULT_BASE_URI = 'https://hst-api.wialon.com/wialon/ajax.html';

    protected string $baseUri;
    protected RequestFactoryInterface $requestFactory;
    protected UriFactoryInterface $uriFactory;
    protected StreamFactoryInterface $streamFactory;

    public function __construct(?string $baseUri = null)
    {
        $this->baseUri = $baseUri ?? self::DEFAULT_BASE_URI;
        $this->uriFactory = Psr17FactoryDiscovery::findUriFactory();
        $this->requestFactory = Psr17FactoryDiscovery::findRequestFactory();
        $this->streamFactory = Psr17FactoryDiscovery::findStreamFactory();
    }

    public function baseUri(): string
    {
        return $this->baseUri;
    }

    public function makeLoginRequest(string $token): RequestInterface
    {
        $uri = $this->uriFactory->createUri($this->baseUri);
        $content = self::encodeParams($this->getLoginRequestParams($token));
        $body = $this->streamFactory->createStream($content);
        return $this->requestFactory
            ->createRequest('POST', $uri)
            ->withHeader('Accept', 'application/json')
            ->withHeader('Content-Type', 'application/x-www-form-urlencoded')
            ->withBody($body);
    }

    public function makeLogoutRequest(string $session_id): RequestInterface
    {
        $uri = $this->uriFactory->createUri($this->baseUri);
        $content = self::encodeParams($this->getLogoutRequestParams($session_id));
        $body = $this->streamFactory->createStream($content);
        return $this->requestFactory
            ->createRequest('POST', $uri)
            ->withHeader('Accept', 'application/json')
            ->withHeader('Content-Type', 'application/x-www-form-urlencoded')
            ->withBody($body);
    }

    public function makeSearchItemsRequest(array $params, string $session_id): RequestInterface
    {
        $uri = $this->uriFactory->createUri($this->baseUri);
        $content = self::encodeParams($this->getSearchItemsRequestParams($params, $session_id));
        $body = $this->streamFactory->createStream($content);
        return $this->requestFactory->createRequest('POST', $uri)->withBody($body);
    }

    private static function encodeParams(array $params): string
    {
        return join(
            '&',
            array_map(
                fn ($k, $v) => $k . '=' . urlencode(is_object($v) || is_array($v) ? json_encode($v) : $v),
                array_keys($params),
                array_values($params)
            )
        );
    }

    private function getLoginRequestParams(string $token): array
    {
        return [
            'svc' => 'token/login',
            'params' => json_encode(['token' => urlencode($token)]),
        ];
    }

    private function getLogoutRequestParams(string $session_id): array
    {
        return [
            'svc' => 'core/logout',
            'params' => '{}',
            'sid' => $session_id,
        ];
    }

    private function getSearchItemsRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'core/search_items',
            'params' => json_encode($params),
            'sid' => $session_id,
        ];
    }
}