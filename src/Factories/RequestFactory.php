<?php

/**
 * jhamnerx/wialon-api-php
 *
 * Cliente API de Wialon.
 *
 * @author Jhamner
 * @copyright 2025 Jhamner
 * @license https://github.com/jhamnerx/wialon-api-php/blob/main/LICENSE MIT License
 */

declare(strict_types=1);

namespace Jhamnerx\WialonApiPhp\Factories;

use Http\Discovery\Psr17FactoryDiscovery;
use InvalidArgumentException;
use JsonException;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriInterface;
use Throwable;
use Jhamnerx\WialonApiPhp\Requests\GisGeocodeRequestParameters;
use Jhamnerx\WialonApiPhp\Requests\GisGetRouteParameters;
use Jhamnerx\WialonApiPhp\Requests\GisIntelligentSearchParameters;

class RequestFactory
{
    private const DEFAULT_BASE_URI = 'https://hst-api.wialon.com';
    private const PATH_AJAX = 'wialon/ajax.html';
    private const PATH_GIS_GEOCODE = 'gis_geocode';
    protected UriInterface $baseUri;
    protected RequestFactoryInterface $requestFactory;
    protected StreamFactoryInterface $streamFactory;

    /**
     * Crea una nueva fábrica de peticiones
     *
     * @param  string|UriInterface|null  $baseUri  URI base del servicio
     *
     * @throws InvalidArgumentException Cuando la URI base personalizada del servicio no es válida.
     */
    public function __construct(UriInterface|string $baseUri = null)
    {
        $this->initializeBaseUri($baseUri);
        $this->requestFactory = Psr17FactoryDiscovery::findRequestFactory();
        $this->streamFactory = Psr17FactoryDiscovery::findStreamFactory();
    }

    /**
     * Obtiene o establece la URI base del servicio.
     *
     * Cuando se especifica el parámetro opcional de nuevo valor, el valor de la URI
     * base del servicio se actualiza si es válido.
     *
     * Si el nuevo valor no es válido o es `null` (no especificado), la URI
     * base del servicio no se actualiza.
     *
     * @param  string|UriInterface|null  $new_value  Valor opcional de nueva URI base
     * del servicio.
     *
     * @return UriInterface La URI base actual del servicio.
     */
    public function baseUri(UriInterface|string $new_value = null): UriInterface
    {
        if (null !== $new_value) {
            $this->setBaseUri($new_value);
        }
        return $this->baseUri;
    }

    /**
     * @throws JsonException
     */
    public function makeGeofencesByResourceIdRequest(
        int $resource_id,
        string $session_id,
        array $ids = [],
        int $flags = 0x10
    ): RequestInterface {
        return $this->makeRequest(
            self::encodeParams($this->getResourceGetZoneDataParams($resource_id, $session_id, $ids, $flags))
        );
    }

    /**
     * @param  GisGeocodeRequestParameters  $params
     *
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeGisGeocodeRequest(GisGeocodeRequestParameters $params): RequestInterface
    {
        return $this->makeRequest($params->urlEncode(), self::PATH_GIS_GEOCODE);
    }

    public function makeGisGetRouteRequest(GisGetRouteParameters $params): RequestInterface
    {
        return $this->makeRequest($params->urlEncode(), 'gis_get_route');
    }

    public function makeGisIntelligentSearchRequest(GisIntelligentSearchParameters $params): RequestInterface
    {
        return $this->makeRequest($params->urlEncode(), 'gis_searchintelli');
    }

    /**
     * @throws JsonException
     */
    public function makeLoginRequest(string $token): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getLoginRequestParams($token)));
    }

    /**
     * @throws JsonException
     */
    public function makeLogoutRequest(string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getLogoutRequestParams($session_id)));
    }

    /**
     * @param  array<string,mixed>  $params
     * @param  string  $session_id
     *
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeSearchItemsRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getSearchItemsRequestParams($params, $session_id)));
    }


    public function makeExecReportRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->execReporteRequestParams($params, $session_id)));
    }

    public function makeSelectResultRowsReportRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->selectResultRowsRequestParams($params, $session_id)));
    }
    public function makeCleanupResultReportRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->cleanupResultsRequestParams($params, $session_id)));
    }

    /**
     * Crea petición para cargar mensajes en un intervalo
     * 
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeLoadIntervalRequest(array $params, string $session_id): RequestInterface
    {

        return $this->makeRequest(self::encodeParams($this->getLoadIntervalRequestParams($params, $session_id)));
    }

    /**
     * Crea petición para obtener mensajes del cargador
     * 
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeGetMessagesRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getGetMessagesRequestParams($params, $session_id)));
    }

    /**
     * Crea petición para descargar mensajes del cargador
     * 
     * @param string $session_id
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeUnloadRequest(string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getUnloadRequestParams($session_id)));
    }

    /**
     * Crea petición para buscar un elemento por ID
     * 
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeSearchItemRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getSearchItemRequestParams($params, $session_id)));
    }

    /**
     * Crea petición para obtener la lista de tokens
     * 
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeTokenListRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getTokenListRequestParams($params, $session_id)));
    }

    /**
     * Crea petición para crear, actualizar o eliminar un token
     * 
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return RequestInterface
     * @throws JsonException
     */
    public function makeTokenUpdateRequest(array $params, string $session_id): RequestInterface
    {
        return $this->makeRequest(self::encodeParams($this->getTokenUpdateRequestParams($params, $session_id)));
    }


    /**
     * @param  array<string,bool|float|int|string|null|\JsonSerializable|array>  $params
     *
     * @return string
     * @throws JsonException
     */
    private static function encodeParams(array $params): string
    {
        return join(
            '&',
            array_map(
                fn($k, $v) => $k . '=' . urlencode(is_object($v) || is_array($v) ? json_encode($v, JSON_THROW_ON_ERROR) : strval($v)),
                array_keys($params),
                array_values($params)
            )
        );
    }

    private function initializeBaseUri(UriInterface|string|null $uri): void
    {
        if ($uri instanceof UriInterface) {
            $baseUri = $uri;
        } else {
            $uri = $uri ?? self::DEFAULT_BASE_URI;
            try {
                $baseUri = Psr17FactoryDiscovery::findUriFactory()->createUri($uri);
            } catch (Throwable $exception) {
                throw new InvalidArgumentException(
                    sprintf('The base URI value "%s" is not valid.', $uri),
                    0,
                    $exception
                );
            }
        }
        if (! $this->validateBaseUri($baseUri)) {
            throw new InvalidArgumentException(sprintf('The base URI value "%s" is not valid.', $uri), 0);
        }
        $this->baseUri = $baseUri;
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

    private function setBaseUri(UriInterface|string $newBaseUri): void
    {
        if ($newBaseUri instanceof UriInterface) {
            $baseUri = $newBaseUri;
        } else {
            $uriFactory = Psr17FactoryDiscovery::findUriFactory();
            try {
                $baseUri = $uriFactory->createUri($newBaseUri);
            } catch (Throwable) {
                return;
            }
        }
        if ($this->validateBaseUri($baseUri)) {
            $this->baseUri = $baseUri;
        }
    }

    private function validateBaseUri(UriInterface $uri): bool
    {
        return ('' !== $uri->getScheme()) && ('' !== $uri->getHost());
    }

    /**
     * @param  string  $token
     *
     * @return array{svc:string,params:string}
     * @throws JsonException
     */
    private function getLoginRequestParams(string $token): array
    {
        return [
            'svc' => 'token/login',
            'params' => json_encode(['token' => urlencode($token)], JSON_THROW_ON_ERROR),
        ];
    }

    /**
     * @param  string  $session_id
     *
     * @return array{svc:string,params:string,sid:string}
     */
    private function getLogoutRequestParams(string $session_id): array
    {
        return [
            'svc' => 'core/logout',
            'params' => '{}',
            'sid' => $session_id,
        ];
    }

    /**
     * @param  int  $resource_id
     * @param  string  $session_id
     * @param  array  $ids
     * @param  int  $flags
     *
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getResourceGetZoneDataParams(int $resource_id, string $session_id, array $ids = [], int $flags = 0x10): array
    {
        $params = [
            'itemId' => $resource_id,
            'flags' => $flags,
        ];
        if (count($ids) > 0) {
            $params['col'] = $ids;
        }
        return [
            'svc' => 'resource/get_zone_data',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    /**
     * @param  array<string,mixed>  $params
     * @param  string  $session_id
     *
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getSearchItemsRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'core/search_items',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    private function execReporteRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'report/exec_report',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }
    private function selectResultRowsRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'report/select_result_rows',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }
    private function cleanupResultsRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'report/cleanup_result',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    /**
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getLoadIntervalRequestParams(array $params, string $session_id): array
    {

        return [
            'svc' => 'messages/load_interval',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    /**
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getGetMessagesRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'messages/get_messages',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    /**
     * @param string $session_id
     * @return array{svc:string,params:string,sid:string}
     */
    private function getUnloadRequestParams(string $session_id): array
    {
        return [
            'svc' => 'messages/unload',
            'params' => '{}',
            'sid' => $session_id,
        ];
    }

    /**
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getSearchItemRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'core/search_item',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    /**
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getTokenListRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'token/list',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }

    /**
     * @param array<string,mixed> $params
     * @param string $session_id
     * @return array{svc:string,params:string,sid:string}
     * @throws JsonException
     */
    private function getTokenUpdateRequestParams(array $params, string $session_id): array
    {
        return [
            'svc' => 'token/update',
            'params' => json_encode($params, JSON_THROW_ON_ERROR),
            'sid' => $session_id,
        ];
    }
}
