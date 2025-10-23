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

namespace Jhamnerx\WialonApiPhp;

use InvalidArgumentException;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;
use Jhamnerx\WialonApiPhp\Factories\HttpClientFactory;
use Jhamnerx\WialonApiPhp\Factories\RequestFactory;
use Jhamnerx\WialonApiPhp\Requests\AddressFormat;
use Jhamnerx\WialonApiPhp\Requests\GisGeocodeRequestParameters;
use Jhamnerx\WialonApiPhp\Requests\GisGetRouteParameters;
use Jhamnerx\WialonApiPhp\Requests\GisIntelligentSearchParameters;
use Jhamnerx\WialonApiPhp\Responses\GisIntelligentSearchItems;
use Jhamnerx\WialonApiPhp\Responses\GisRoute;
use Jhamnerx\WialonApiPhp\Responses\WialonResponse;

class Wialon
{
    private ClientInterface $httpClient;
    private RequestFactory $requestFactory;
    private ?string $sessionId = null;
    /** @var array<string,mixed>|null Datos del usuario */
    private ?array $user = null;

    /**
     * Crea una nueva instancia del servicio Wialon.
     *
     * @param  string|UriInterface|null  $baseUri  URI base personalizada opcional
     * del servicio. Si no se especifica, la URI base del servicio es
     * `https://hst-api.wialon.com`.
     * @param  ClientInterface|null  $client  Implementación opcional de cliente
     * HTTP PSR-7. Si no se especifica, el servicio intenta descubrir una
     * implementación.
     *
     * @throws InvalidArgumentException Cuando `$baseUri` no es válida.
     */
    public function __construct(UriInterface|string $baseUri = null, ?ClientInterface $client = null)
    {
        $this->initializeHttpClient($client);
        $this->initializeRequestFactory($baseUri);
    }

    /**
     * Obtiene o establece la URI base del servicio.
     *
     * Cuando se especifica el parámetro opcional `$new_uri`, la URI base del
     * servicio se actualiza si es válida.
     *
     * Si el valor `$new_uri` no es válido o es `null` (no especificado), la
     * URI base del servicio no se actualiza.
     *
     * @param  string|UriInterface|null  $new_uri  El nuevo valor de URI base del servicio.
     *
     * @return UriInterface
     */
    public function baseUri(UriInterface|string $new_uri = null): UriInterface
    {
        return $this->requestFactory->baseUri($new_uri);
    }

    /**
     * Retorna la lista de geocercas disponibles en el recurso especificado.
     *
     * @param  int  $resource_id
     * @param  array  $ids
     * @param  int  $flags
     *
     * @return array<int,array<string,mixed>>
     *
     * @throws WialonException Cuando no hay una sesión activa.
     * @throws WialonException Cuando la petición falla.
     * @throws WialonException Cuando el estado de respuesta no es exitoso.
     * @throws WialonException Cuando la respuesta contiene código de error del servicio.
     * @throws JsonException
     */
    public function geofencesByResourceId(int $resource_id, array $ids = [], int $flags = 0x10): array
    {
        $this->validateSession();
        return $this->parseGeofencesByResourceIdResponse(
            $this->sendRequest(
                $this->requestFactory->makeGeofencesByResourceIdRequest($resource_id, $this->sessionId, $ids, $flags)
            )
        );
    }

    /**
     * Retorna la lista de direcciones de ubicación basadas en la posición especificada.
     *
     * @param  float  $longitude
     * @param  float  $latitude
     * @param  string  $format
     *
     * @return array<int,string>
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function getLocations(float $longitude, float $latitude, string $format = '54321'): array
    {
        $this->validateSession();
        $params = new GisGeocodeRequestParameters($longitude, $latitude, new AddressFormat($format), $this->user['id']);
        $response = $this->sendRequest($this->requestFactory->makeGisGeocodeRequest($params));
        return $this->parseGetLocationsResponse($response);
    }

    /**
     * Retorna la lista de unidades.
     *
     * @return array<string,mixed>
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function getUnits(): array
    {
        $this->validateSession();
        $params = [
            'spec' => [
                'itemsType' => 'avl_unit',
                'propName' => 'sys_name',
                'propValueMask' => '*',
                'sortType' => 'sys_name',
                'propType' => '',
            ],
            'force' => 1,
            'flags' => 273, //Advanced properties (256) +  Unit image (16) + General properties (1)
            'from' => 0,
            'to' => 0,
        ];
        $response = $this->sendRequest($this->requestFactory->makeSearchItemsRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Retorna la ruta entre dos puntos.
     *
     * @return WialonResponse<GisRoute>
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @noinspection PhpDocMissingThrowsInspection
     */
    public function gisGetRoute(
        float $latitude1,
        float $longitude1,
        float $latitude2,
        float $longitude2
    ): WialonResponse {
        $this->validateSession();
        $requestParameters = new GisGetRouteParameters(
            $latitude1,
            $longitude1,
            $latitude2,
            $longitude2,
            1,
            $this->user['id'],
        );
        $response = $this->sendRequest($this->requestFactory->makeGisGetRouteRequest($requestParameters));
        /** @noinspection PhpUnhandledExceptionInspection */
        return new WialonResponse(GisRoute::class, $response);
    }

    /**
     * Busca coordenadas para la frase de dirección especificada.
     *
     * @return WialonResponse<GisIntelligentSearchItems>
     * @throws WialonException Cuando no hay una sesión activa.
     */
    public function gisIntelligentSearch(
        string $phrase,
        int $count = 10,
        int $indexFrom = 0,
    ): WialonResponse {
        $this->validateSession();
        $params = new GisIntelligentSearchParameters($phrase, $this->user['id'], $count, $indexFrom);
        $response = $this->sendRequest($this->requestFactory->makeGisIntelligentSearchRequest($params));

        return new WialonResponse(GisIntelligentSearchItems::class, $response);
    }

    /**
     * Retorna el cliente HTTP utilizado para enviar peticiones al servicio web Wialon.
     *
     * @return ClientInterface
     */
    public function httpClient(): ClientInterface
    {
        return $this->httpClient;
    }

    /**
     * Iniciar sesión en el servicio Wialon.
     *
     * Retorna `true` en caso de éxito; `false` cuando la petición del servicio falla.
     *
     * @param  string  $token
     *
     * @return bool
     *
     * @throws WialonException Cuando la petición falla; o cuando el estado de respuesta no es exitoso;
     * o cuando la respuesta contiene código de error.
     * @throws JsonException
     */
    public function login(string $token): bool
    {
        $response = $this->sendRequest($this->requestFactory->makeLoginRequest($token));
        $this->parseLoginResponse($response);
        return $this->sessionId !== null;
    }

    /**
     * Termina la sesión activa actual.
     *
     * @return void
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla;
     * o cuando el estado de respuesta no es exitoso; o cuando la respuesta contiene código de error.
     * @throws JsonException
     */
    public function logout(): void
    {
        $this->validateSession();
        $response = $this->sendRequest($this->requestFactory->makeLogoutRequest($this->sessionId));
        $this->parseLogoutResponse($response);
    }

    /**
     * Obtiene la lista de tokens del usuario actual o de un subusuario
     *
     * @param int|null $userId ID del subusuario (opcional)
     *
     * @return array<int,array<string,mixed>> Lista de tokens
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function tokenList(?int $userId = null): array
    {
        $this->validateSession();
        $params = [];
        if ($userId !== null) {
            $params['userId'] = $userId;
        }
        $response = $this->sendRequest($this->requestFactory->makeTokenListRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Crea, edita o elimina un token
     *
     * @param string $callMode Modo de operación: 'create', 'update' o 'delete'
     * @param string|null $h Nombre del token (72 caracteres, requerido para update/delete)
     * @param string|null $app Nombre de la aplicación (requerido para create/update)
     * @param int|null $at Tiempo de activación del token en UNIX timestamp (0 para activación inmediata, requerido para create/update)
     * @param int|null $dur Duración del token en segundos después de la activación (0 para duración infinita, requerido para create/update)
     * @param int|null $fl Flags de acceso (requerido para create/update)
     * @param string|null $p Parámetros personalizados como JSON string (requerido para create/update)
     * @param array<int>|null $items Lista de IDs de elementos a los que el token otorga acceso
     * @param int|null $userId ID del subusuario para gestionar tokens de otros usuarios
     * @param bool $deleteAll Si es true, elimina todos los tokens creados (solo para callMode='delete')
     *
     * @return array<string,mixed> Datos del token creado/actualizado
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function tokenUpdate(
        string $callMode,
        ?string $h = null,
        ?string $app = null,
        ?int $at = null,
        ?int $dur = null,
        ?int $fl = null,
        ?string $p = null,
        ?array $items = null,
        ?int $userId = null,
        bool $deleteAll = false
    ): array {
        $this->validateSession();

        $params = ['callMode' => $callMode];

        if ($userId !== null) $params['userId'] = $userId;
        if ($h !== null) $params['h'] = $h;
        if ($app !== null) $params['app'] = $app;
        if ($at !== null) $params['at'] = $at;
        if ($dur !== null) $params['dur'] = $dur;
        if ($fl !== null) $params['fl'] = $fl;
        if ($p !== null) $params['p'] = $p;
        if ($items !== null) $params['items'] = $items;
        if ($deleteAll) $params['deleteAll'] = $deleteAll;

        $response = $this->sendRequest($this->requestFactory->makeTokenUpdateRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Retorna el identificador de sesión actual; `null` cuando no hay sesión actual.
     *
     * @return string|null
     */
    public function sessionId(): ?string
    {
        return $this->sessionId;
    }

    /**
     * Retorna la lista de unidades que coinciden con el patrón de nombre especificado.
     *
     * @param  string  $name
     * @param  int  $flags
     *
     * @return array<int,array<string,mixed>>
     *
     * @throws WialonException Cuando la petición falla; o cuando el código de respuesta no es exitoso;
     * o cuando la respuesta contiene código de error.
     * @throws JsonException
     */
    public function unitByName(string $name, $flags = 0x411): array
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
            'flags' => $flags,
            'from' => 0,
            'to' => 0,
        ];
        $response = $this->sendRequest($this->requestFactory->makeSearchItemsRequest($params, $this->sessionId));
        return $this->parseUnitByNameResponse($response);
    }

    /**
     * Executes a report based on the provided template ID and time range.
     *
     * @param int $templateId The ID of the report template to use. Default is 21.
     * @param int $from The start time for the report in Unix timestamp format.
     * @param int $to The end time for the report in Unix timestamp format.
     * @param int|null $objectId The ID of the object to generate the report for. Default is null.
     * @param int $flags Additional flags for report execution. Default is 16777216.
     *
     * @return mixed The result of the report execution.
     */
    public function execReport($templateId = 21, int $from, int $to, int $objectId =  null, int $flags = 16777216)
    {

        $this->validateSession();

        $params = [
            'reportResourceId' => '401615271',
            'reportTemplateId' => $templateId,
            'reportTemplate' => 'null',
            'reportObjectId' => $objectId,
            'reportObjectSecId' => 0,
            'interval' => [
                'from' => $from,
                'to' => $to,
                'flags' => $flags,
            ],
        ];

        $response = $this->sendRequest($this->requestFactory->makeExecReportRequest($params, $this->sessionId));

        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Selects result rows from a report within a specified time range.
     *
     * @param int $from The start row index for the report.
     * @param int $to The end row index for the report.
     * @param int $level The level of detail for the report (default is 0).
     * @param int $unitInfo The unit information flag (default is 1).
     * @return array The selected result rows from the report.
     */
    public function selectResultRowsReport(int $from, int $to, int $level = 0, int $unitInfo = 1)
    {
        $this->validateSession();

        $params = [
            'tableIndex' => 0,
            'config' => [
                'type' => 'range',
                'data' => [
                    'from' => $from,
                    'to' => $to,
                    'level' => $level,
                    'unitInfo' => $unitInfo,
                ],
            ],
        ];

        $response = $this->sendRequest($this->requestFactory->makeSelectResultRowsReportRequest($params, $this->sessionId));

        return $this->validateAndDecodeResponse($response);
    }

    public function cleanupResultsReport()
    {
        $this->validateSession();

        $params = [];

        $response = $this->sendRequest($this->requestFactory->makeSelectResultRowsReportRequest($params, $this->sessionId));

        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Carga mensajes para un intervalo específico en el cargador de mensajes
     *
     * @param int $itemId ID de la unidad o recurso
     * @param int $timeFrom Inicio del intervalo (timestamp Unix)
     * @param int $timeTo Fin del intervalo (timestamp Unix)
     * @param int $flags Flags para cargar mensajes (por defecto: 1)
     * @param int $flagsMask Máscara de flags (por defecto: 65281)
     * @param int $loadCount Número de mensajes a retornar (por defecto: 0xffffffff para todos)
     *
     * @return array<string,mixed>
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function loadInterval(int $itemId, int $timeFrom, int $timeTo, int $flags = 1, int $flagsMask = 65281, int $loadCount = 0xffffffff): array
    {

        $this->validateSession();
        $params = [
            'itemId' => $itemId,
            'timeFrom' => $timeFrom,
            'timeTo' => $timeTo,
            'flags' => $flags,
            'flagsMask' => $flagsMask,
            'loadCount' => $loadCount,
        ];
        $response = $this->sendRequest($this->requestFactory->makeLoadIntervalRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Obtiene mensajes del cargador de mensajes
     *
     * @param int|null $indexFrom Índice del primer mensaje solicitado
     * @param int|null $indexTo Índice del último mensaje solicitado
     * @param int|null $timeFrom Inicio del intervalo
     * @param int|null $timeTo Fin del intervalo
     * @param string|null $filter Filtro, buscar en parámetros pos y p
     * @param int $flags Flags para cargar mensajes (por defecto: 0)
     * @param int $flagsMask Máscara de flags (por defecto: 0)
     * @param int $loadCount Número de mensajes a retornar (por defecto: 0xffffffff para todos)
     *
     * @return array<int,array<string,mixed>>
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function getMessages(?int $indexFrom = null, ?int $indexTo = null, ?int $timeFrom = null, ?int $timeTo = null, ?string $filter = null, int $flags = 0, int $flagsMask = 0, int $loadCount = 0xffffffff): array
    {
        $this->validateSession();
        $params = [];

        if ($indexFrom !== null) $params['indexFrom'] = $indexFrom;
        if ($indexTo !== null) $params['indexTo'] = $indexTo;
        if ($timeFrom !== null) $params['timeFrom'] = $timeFrom;
        if ($timeTo !== null) $params['timeTo'] = $timeTo;
        if ($filter !== null) $params['filter'] = $filter;
        if ($flags !== 0) $params['flags'] = $flags;
        if ($flagsMask !== 0) $params['flagsMask'] = $flagsMask;
        if ($loadCount !== 0xffffffff) $params['loadCount'] = $loadCount;

        $response = $this->sendRequest($this->requestFactory->makeGetMessagesRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Descarga mensajes cargados con messages/load_interval
     *
     * @return int Número de mensajes descargados
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function unload(): int
    {
        $this->validateSession();
        $response = $this->sendRequest($this->requestFactory->makeUnloadRequest($this->sessionId));
        $data = json_decode((string)$response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        // unload retorna un int, no un array
        return is_int($data) ? $data : 0;
    }

    /**
     * Busca un elemento por su ID
     *
     * @param int $id ID del elemento
     * @param int $flags Flags con propiedades para el resultado (por defecto: 1)
     *
     * @return array<string,mixed>
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function searchItem(int $id, int $flags = 1): array
    {
        $this->validateSession();
        $params = [
            'id' => $id,
            'flags' => $flags,
        ];
        $response = $this->sendRequest($this->requestFactory->makeSearchItemRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Busca elementos por propiedades específicas
     *
     * Este método simplifica la búsqueda de elementos en Wialon. Solo necesitas especificar
     * el tipo de elemento, la propiedad a buscar y el valor de búsqueda.
     *
     * Ejemplos de uso:
     * - Buscar unidad por nombre: searchItems('avl_unit', 'sys_name', 'Unit123')
     * - Buscar con wildcard: searchItems('avl_unit', 'sys_name', 'Test*')
     * - Buscar por ID: searchItems('avl_unit', 'sys_id', '123456')
     * - Buscar recursos: searchItems('avl_resource', 'sys_name', 'Resource*')
     * - Buscar usuarios: searchItems('user', 'sys_name', 'admin')
     *
     * @param string $itemsType Tipo de elemento: avl_unit, avl_resource, user, avl_route, etc.
     * @param string $propName Propiedad a buscar: sys_name, sys_id, sys_unique_id, etc.
     * @param string $propValueMask Valor o máscara de búsqueda (soporta wildcards: *, >, <, =)
     * @param int $flags Flags con propiedades (por defecto: 273 = 1+16+256)
     *
     * @return array<string,mixed> Resultado con items encontrados, searchSpec, totalItemsCount, etc.
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function searchItems(string $itemsType, string $propName, string $propValueMask, int $flags = 273): array
    {
        $this->validateSession();
        $params = [
            'spec' => [
                'itemsType' => $itemsType,
                'propName' => $propName,
                'propValueMask' => $propValueMask,
                'sortType' => $propName,
            ],
            'force' => 1,
            'flags' => $flags,
            'from' => 0,
            'to' => 0,
        ];
        $response = $this->sendRequest($this->requestFactory->makeSearchItemsRequest($params, $this->sessionId));
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * Función personalizada que obtiene el último mensaje y ubicación de una unidad por nombre
     *
     * @param string $unitName Nombre de la unidad a buscar
     *
     * @return array<string,mixed>|null Array con la unidad, sensores, contadores y último mensaje, o null si no se encuentra
     *
     * @throws WialonException Cuando no hay una sesión activa; o cuando la petición falla; o cuando el estado 
     * de respuesta no es el código de éxito; o cuando la respuesta contiene código de error.
     * @throws JsonException Cuando el cuerpo de respuesta no puede ser parseado como JSON.
     */
    public function lastMessageAndLocation(string $unitName): ?array
    {
        $this->validateSession();

        // Buscar la unidad por nombre usando searchItems con flags específicos
        // Flags: 0x00000400 + 0x00001000 + 0x00002000 + 0x00000001 = 1024 + 4096 + 8192 + 1 = 13313
        $flags = 1024 + 4096 + 8192 + 1; // 13313

        $searchResult = $this->searchItems('avl_unit', 'sys_name', $unitName, $flags);

        if (empty($searchResult['items'])) {
            return null; // No se encontró la unidad
        }

        $unit = $searchResult['items'][0];

        // Extraer información de ubicación del último mensaje si está disponible
        $location = null;
        if (isset($unit['pos'])) {
            $location = [
                'lat' => $unit['pos']['y'],
                'lng' => $unit['pos']['x'],
                'speed' => $unit['pos']['s'] ?? 0,
                'course' => $unit['pos']['c'] ?? 0
            ];
        }

        return [
            'unit' => $unit,
            'location' => $location,
            'sensors' => $unit['sns'] ?? [],
            'counters' => $unit['cneh'] ?? [],
            'last_message' => $unit['lmsg'] ?? null
        ];
    }
    /**
     * @param  RequestInterface  $request
     *
     * @return ResponseInterface
     *
     * @throws WialonException Cuando la petición HTTP falla.
     */
    private function sendRequest(RequestInterface $request): ResponseInterface
    {
        try {
            return $this->httpClient->sendRequest($request);
        } catch (ClientExceptionInterface $exception) {
            throw WialonException::fromClientExceptionInterface($exception);
        }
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

    /**
     * @param  string|UriInterface|null  $baseUri
     *
     * @return void
     *
     * @throws InvalidArgumentException Cuando `$baseUri` no es válida.
     */
    private function initializeRequestFactory(UriInterface|string $baseUri = null): void
    {
        $this->requestFactory = new RequestFactory($baseUri);
    }

    /**
     * Verifica que el ID de sesión sea válido.
     *
     * @return void
     *
     * @throws WialonException Cuando el ID de sesión es `null`.
     */
    private function validateSession(): void
    {
        if ($this->sessionId === null) {
            throw WialonException::noSessionException();
        }
    }

    /**
     * @param  ResponseInterface  $response
     *
     * @return array<int,array<string,mixed>>
     */
    private function parseGeofencesByResourceIdResponse(ResponseInterface $response): array
    {
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * @param  ResponseInterface  $response
     *
     * @return array<int,string|array<string,mixed>>
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso;
     * o cuando la respuesta contiene código de error.
     */
    private function parseGetLocationsResponse(ResponseInterface $response): array
    {
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * @param  ResponseInterface  $response
     *
     * @return void
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso;
     * o cuando la respuesta contiene código de error.
     */
    private function parseLoginResponse(ResponseInterface $response): void
    {
        $data = $this->validateAndDecodeResponse($response);
        $this->sessionId = $data['eid'];
        $this->user = $data['user'];
    }

    /**
     * @param  ResponseInterface  $response
     *
     * @return void
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso;
     * o cuando la respuesta contiene código de error.
     */
    private function parseLogoutResponse(ResponseInterface $response): void
    {
        $data = $this->validateAndDecodeResponse($response);
        if (array_key_exists('error', $data) && $data['error'] === 0) {
            $this->sessionId = null;
            $this->user = null;
        }
    }

    /**
     * @param  ResponseInterface  $response
     *
     * @return array<int,array<string,mixed>>
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso;
     * o cuando la respuesta contiene código de error.
     */
    private function parseUnitByNameResponse(ResponseInterface $response): array
    {
        return $this->validateAndDecodeResponse($response);
    }

    /**
     * @param  ResponseInterface  $response
     *
     * @return array<int,string|array<string,mixed>>|array<string,mixed>
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso;
     * o cuando el cuerpo de respuesta tiene código de error.
     */
    private function validateAndDecodeResponse(ResponseInterface $response): array
    {
        $this->validateResponseStatusCode($response->getStatusCode());
        $data = json_decode((string)$response->getBody(), true);
        $this->validateResponseError($data);
        return $data;
    }

    /**
     * @param  int  $http_status_code
     *
     * @return void
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso.
     */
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
     * Valida si los datos de respuesta contienen código de error.
     *
     * @param  array<string,mixed>  $data
     *
     * @return void
     *
     * @throws WialonException Cuando los datos de respuesta contienen código de error.
     */
    private function validateResponseError(array $data): void
    {
        $error_code = array_key_exists('error', $data) ? intval($data['error']) : 0;
        if ($error_code !== 0) {
            throw WialonException::serviceError($error_code);
        }
    }
}
