<?php

/*
 * jhamnerx/wialon-api-php
 *
 * Cliente API de Wialon
 *
 * Copyright (c) 2025. Jhamner
 */

declare(strict_types=1);

namespace Jhamnerx\WialonApiPhp\Contracts;

/**
 * Datos de respuesta del servicio Wialon.
 */
interface ResponseData
{
    /**
     * Crea una instancia de la clase implementadora desde el array JSON decodificado del cuerpo de respuesta.
     *
     * @param  mixed  $source  El array JSON decodificado.
     *
     * @return ResponseData
     */
    public static function fromResponseJson(mixed $source): ResponseData;
}
