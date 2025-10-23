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

use Psr\Http\Client\ClientExceptionInterface;

/**
 * Excepción lanzada si ocurre un error del cliente Wialon.
 */
class WialonException extends \RuntimeException
{
    private const SERVICE_ERROR_MESSAGES = [
        0 => 'Éxito.',
        1 => 'Sesión inválida.',
        2 => 'Nombre de servicio inválido.',
        3 => 'Resultado inválido.',
        4 => 'Entrada inválida.',
        5 => 'Error al realizar la petición.',
        6 => 'Error desconocido.',
        7 => 'Acceso denegado.',
        8 => 'Nombre de usuario o contraseña inválidos.',
        9 => 'Servidor de autorización no disponible.',
        10 => 'Límite de peticiones concurrentes alcanzado.',
        11 => 'Error al restablecer contraseña.',
        14 => 'Error de facturación.',
        1001 => 'No hay mensajes para el intervalo seleccionado.',
        1002 => 'Ya existe un elemento con las mismas propiedades o no puede ser creado según las restricciones de facturación.',
        1003 => 'Solo se permite una petición en este momento.',
        1004 => 'Se ha excedido el límite de mensajes.',
        1005 => 'El tiempo de ejecución ha excedido el límite.',
        1006 => 'Se excedió el límite de intentos para introducir un código de autorización de dos factores.',
        1011 => 'Tu IP ha cambiado o la sesión ha expirado.',
        2006 => 'No es posible transferir la unidad a esta cuenta.',
        2008 => 'El usuario no tiene acceso a la unidad (debido a la transferencia a nueva cuenta).',
        2014 => 'El usuario seleccionado es creador de algunos objetos del sistema, por lo tanto no puede ser vinculado a nueva cuenta.',
        2015 => 'No se puede eliminar el sensor porque está siendo usado en otro sensor o propiedades avanzadas de la unidad.',
    ];

    /**
     * Crear excepción para ser lanzada cuando el cliente HTTP lanza una excepción.
     *
     * @param  ClientExceptionInterface  $exception
     *
     * @return self
     */
    public static function fromClientExceptionInterface(ClientExceptionInterface $exception): self
    {
        return new self('Falló la petición del servicio.', 9000, $exception);
    }

    /**
     * Crear excepción para ser lanzada cuando el cliente no tiene un ID de sesión.
     *
     * @return self
     */
    public static function noSessionException(): self
    {
        return new self('El cliente no tiene ID de sesión.', 9001);
    }

    /**
     * Crear excepción para ser lanzada cuando la respuesta incluye código de error.
     *
     * @param  int  $error_code
     *
     * @return self
     */
    public static function serviceError(int $error_code): self
    {
        $error_message = array_key_exists($error_code, self::SERVICE_ERROR_MESSAGES) ?
            self::SERVICE_ERROR_MESSAGES[$error_code] : "Código de error de servicio desconocido $error_code.";
        return new self("Error del servicio: $error_message", $error_code);
    }

    /**
     * Crear excepción para ser lanzada cuando el código de estado HTTP de respuesta es código de error del cliente.
     *
     * @param  int  $http_status
     *
     * @return self
     */
    public static function clientErrorHttpCode(int $http_status): self
    {
        $error_message = "Código de error del cliente: $http_status.";
        return new self($error_message, 10000 + $http_status);
    }

    /**
     * Crear excepción para ser lanzada cuando el código de estado HTTP de respuesta es código de error del servidor.
     *
     * @param  int  $http_status
     *
     * @return self
     */
    public static function serverErrorHttpCode(int $http_status): self
    {
        $error_message = "Código de error del servidor: $http_status.";
        return new self($error_message, 20000 + $http_status);
    }

    /**
     * Crear excepción para ser lanzada cuando el código de estado HTTP de respuesta no es el código esperado.
     *
     * @param  int  $http_status
     *
     * @return self
     */
    public static function unexpectedHttpCode(int $http_status): self
    {
        $error_message = "Código inesperado: $http_status.";
        return new self($error_message, 30000 + $http_status);
    }
}
