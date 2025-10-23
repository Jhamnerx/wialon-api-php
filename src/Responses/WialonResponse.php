<?php

/*
 * jhamnerx/wialon-api-php
 *
 * Cliente API de Wialon
 *
 * Copyright (c) 2025. Jhamner
 */

namespace Jhamnerx\WialonApiPhp\Responses;

use JsonException;
use Psr\Http\Message\ResponseInterface;
use ReflectionClass;
use ReflectionException;
use Jhamnerx\WialonApiPhp\Contracts\ResponseData;
use Jhamnerx\WialonApiPhp\WialonException;

/**
 * @template-covariant  TData of ResponseData  El tipo de datos de respuesta.
 */
class WialonResponse
{
    /** @var ResponseData Los datos de respuesta */
    protected ResponseData $data;

    /**
     * @param  class-string<TData>  $dataClass
     *
     * @throws WialonException Cuando el código de estado HTTP de respuesta no es exitoso.
     * @throws ReflectionException Cuando la clase de datos no existe.
     */
    public function __construct(string $dataClass, public readonly ResponseInterface $response)
    {
        $this->verifyResponseHttpStatusCode();
        $this->data = $this->decodeResponse($dataClass);
    }

    /**
     * Los datos de respuesta.
     *
     * @return TData
     */
    public function data()
    {
        return $this->data;
    }

    /**
     * @throws WialonException Cuando el código de estado HTTP no es exitoso.
     */
    protected function verifyResponseHttpStatusCode(): void
    {
        $httpStatusCode = $this->response->getStatusCode();
        if ($httpStatusCode !== 200) {
            if ($httpStatusCode >= 400 && $httpStatusCode < 500) {
                throw WialonException::clientErrorHttpCode($httpStatusCode);
            }
            if ($httpStatusCode >= 500 && $httpStatusCode < 600) {
                throw WialonException::serverErrorHttpCode($httpStatusCode);
            }
            throw WialonException::unexpectedHttpCode($httpStatusCode);
        }
    }

    /**
     * @param  class-string<ResponseData>  $dataClass
     *
     * @throws WialonException Cuando el cuerpo de respuesta no puede ser decodificado como JSON.
     * @throws ReflectionException Cuando la clase no existe.
     */
    protected function decodeResponse(string $dataClass): ResponseData
    {
        try {
            $decoded = json_decode($this->response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new WialonException('No se pudo decodificar la respuesta.', 9002, $exception);
        }

        if (array_key_exists('error', $decoded)) {
            throw WialonException::serviceError((int)$decoded['error']);
        }

        $reflectionClass = new ReflectionClass($dataClass);
        if ($reflectionClass->implementsInterface(ResponseData::class)) {
            return $dataClass::fromResponseJson($decoded);
        }

        return new $dataClass($decoded);
    }
}
