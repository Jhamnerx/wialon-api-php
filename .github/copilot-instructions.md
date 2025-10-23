# jhamnerx/wialon-api-php - Instrucciones para Copilot

## Información del Paquete

**Nombre:** `jhamnerx/wialon-api-php`  
**Namespace:** `Jhamnerx\WialonApiPhp`  
**Repositorio:** https://github.com/jhamnerx/wialon-api-php  
**Fork de:** [xint0/wialon-php](https://gitlab.com/xint0-open-source/wialon-php)

Este paquete es un fork publicado para uso personal con mejoras específicas.

## Arquitectura General

Esta es una librería cliente PHP compatible con PSR para la API de Wialon, construida con autenticación basada en sesiones y patrones de fábrica.

**Componentes Principales:**

- `Wialon.php` - Cliente principal con gestión de sesiones y métodos de API
- `RequestFactory.php` - Construye peticiones PSR-7 para diferentes endpoints
- `HttpClientFactory.php` - Auto-descubre el cliente HTTP PSR-18
- `WialonResponse<T>` - Wrapper genérico de respuesta con datos tipados
- `WialonException` - Manejo de excepciones específicas del servicio

**Flujo de Datos:** Cliente → RequestFactory → Cliente HTTP → Validación de Respuesta → Objetos de Respuesta Tipados

## Patrón de Gestión de Sesiones

Todas las llamadas a la API excepto `login()` requieren una sesión activa. El cliente mantiene:

```php
private ?string $sessionId = null;
private ?array $user = null;  // Datos del usuario desde la respuesta de login
```

**Crítico:** Siempre llama a `validateSession()` antes de operaciones de API. El estado de sesión se establece en `parseLoginResponse()` y se limpia en `parseLogoutResponse()`.

## Patrones de Parámetros de Petición

### Nomenclatura de Métodos de Fábrica

- `makeLoginRequest()` - Endpoints de autenticación principal
- `makeGisGeocodeRequest()` - Servicios GIS con rutas personalizadas
- `makeSearchItemsRequest()` - Búsqueda genérica con parámetros flexibles

### Codificación de Parámetros

- Usa `encodeParams()` para peticiones codificadas en formulario (API principal)
- Usa el método `urlEncode()` en objetos de parámetros para servicios GIS
- Siempre pasa `$session_id` por separado, no en parámetros codificados

### Ejemplo de Construcción de Petición

```php
// API Principal (codificada en formulario)
$params = ['svc' => 'core/logout', 'params' => '{}', 'sid' => $sessionId];
$request = $this->makeRequest(self::encodeParams($params));

// API GIS (query string)
$params = new GisIntelligentSearchParameters($phrase, $userId);
$request = $this->makeRequest($params->urlEncode(), 'gis_searchintelli');
```

## Estrategia de Manejo de Respuestas

### Cadena de Validación

1. Validación de código de estado HTTP (`validateResponseStatusCode()`)
2. Decodificación JSON con `JSON_THROW_ON_ERROR`
3. Verificación de código de error del servicio (`validateResponseError()`)
4. Retorna array decodificado O objeto de respuesta tipado

### Patrones de Códigos de Error

- `9000+` - Excepciones del cliente HTTP
- `10000+` - Errores HTTP del cliente (400-499)
- `20000+` - Errores HTTP del servidor (500-599)
- `30000+` - Códigos HTTP inesperados
- Códigos de error del servicio mapeados en `WialonException::SERVICE_ERROR_MESSAGES`

## Arquitectura de Pruebas

### Estrategia de Mock

Usa `Http\Mock\Client` con `MockClientStrategy` para descubrimiento del cliente HTTP:

```php
ClassDiscovery::prependStrategy(MockClientStrategy::class);
```

### Patrón de Fixtures

Fixtures JSON en `tests/fixtures/` simulan respuestas reales de la API. Carga con:

```php
$this->getFixtureContents('login_response.json')
```

### Organización de Pruebas

- `Unit/` - Pruebas unitarias de componentes
- `Unit/Wialon/` - Pruebas estilo integración de métodos de API
- Cada prueba usa atributos `#[CoversClass]` y `#[UsesClass]`

## Flujo de Trabajo de Desarrollo

### Herramientas de Calidad de Código

```bash
# PHPUnit con cobertura
vendor/bin/phpunit --coverage-html coverage

# Análisis estático PHPStan (nivel 5)
vendor/bin/phpstan analyse

# PHP_CodeSniffer (PSR-12)
vendor/bin/phpcs
```

### Desarrollo con Docker

```bash
# Ejecutar pruebas en contenedor
docker-compose run php vendor/bin/phpunit

# Análisis estático
docker-compose run phpstan
```

## Patrones Clave

### Cumplimiento PSR

- Mensajes HTTP PSR-7 vía `Psr17FactoryDiscovery`
- Auto-descubrimiento de cliente HTTP PSR-18
- Inyección de constructor para testabilidad

### Propiedades de Solo Lectura

Las clases de parámetros de petición usan propiedades `readonly`:

```php
public function __construct(
    public readonly string $phrase,
    public readonly int $userId,
) {}
```

### Tipos de Respuesta Genéricos

`WialonResponse<T>` proporciona seguridad de tipos:

```php
public function gisIntelligentSearch(): WialonResponse<GisIntelligentSearchItems>
```

### Métodos de Fábrica de Excepciones

Crear excepciones con contexto:

```php
WialonException::serviceError($errorCode)
WialonException::fromClientExceptionInterface($exception)
```

## Errores Comunes

- No olvides `validateSession()` para endpoints autenticados
- Los endpoints GIS usan patrones de ruta y codificación diferentes
- El código de error del servicio 0 significa éxito, no fallo
- La estrategia de cliente mock debe configurarse en `setUp()` de las pruebas
- El ID de usuario de la respuesta de login es requerido para operaciones GIS
