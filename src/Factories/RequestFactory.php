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

namespace Xint0\WialonPhp\Factories;

use Http\Discovery\Psr17FactoryDiscovery;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriInterface;

class RequestFactory
{
    private const DEFAULT_BASE_URI = 'https://hst-api.wialon.com';
    private const PATH_AJAX = 'wialon/ajax.html';
    private const PATH_GIS_GEOCODE = 'gis_geocode';

    protected UriInterface $baseUri;
    protected RequestFactoryInterface $requestFactory;
    protected StreamFactoryInterface $streamFactory;

    public function __construct(?string $baseUri = null)
    {
        $this->initializeBaseUri($baseUri);
        $this->requestFactory = Psr17FactoryDiscovery::findRequestFactory();
        $this->streamFactory = Psr17FactoryDiscovery::findStreamFactory();
    }

    public function baseUri(): UriInterface
    {
        return $this->baseUri;
    }

    public function makeGeofencesByResourceIdRequest(int $resource_id, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getResourceGetZoneDataParams($resource_id, $session_id)));
    }

    public function makeGisGeocodeRequest(array $params): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($params), self::PATH_GIS_GEOCODE);
    }

    public function makeLoginRequest(string $token): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getLoginRequestParams($token)));
    }

    public function makeLogoutRequest(string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getLogoutRequestParams($session_id)));
    }

    public function makeSearchItemsRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getSearchItemsRequestParams($params, $session_id)));
    }

    private static function encodeParams(array $params): string
    {
        return join(
            '&',
            array_map(
                fn ($k, $v) => $k . '=' . urlencode(is_object($v) || is_array($v) ? json_encode($v) : strval($v)),
                array_keys($params),
                array_values($params)
            )
        );
    }

    private function makeRequest(string $content, string $path = self::PATH_AJAX): RequestInterface
    {
        $body = $this->streamFactory->createStream($content);
        return $this->requestFactory
            ->createRequest('POST', $this->baseUri->withPath($path))
            ->withHeader('Accept', 'application/json')
            ->withHeader('Content-Type', 'application/x-www-form-urlencoded')
            ->withBody($body);
    }

    private function initializeBaseUri(?string $baseUri): void
    {
        $uriFactory = Psr17FactoryDiscovery::findUriFactory();
        $this->baseUri = $uriFactory->createUri($baseUri ?? self::DEFAULT_BASE_URI);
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

    private function getResourceGetZoneDataParams(int $resource_id, string $session_id): array
    {
        return [
            'svc' => 'resource/get_zone_data',
            'params' => json_encode([
                'itemId' => $resource_id,
                'flags' => 0x10,
            ]),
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