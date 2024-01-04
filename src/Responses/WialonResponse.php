<?php

/*
 * xint0/wialon-php
 *
 * Wialon API client
 *
 * Copyright (c) 2023. Rogelio Jacinto
 */

namespace Xint0\WialonPhp\Responses;

use Psr\Http\Message\ResponseInterface;
use Xint0\WialonPhp\WialonException;

/**
 * @template TData The type of response data.
 */
class WialonResponse
{
    /**
     * @param  class-string  $dataClass
     *
     * @throws WialonException When response HTTP status code is not success.
     */
    public function __construct(string $dataClass, public readonly ResponseInterface $response)
    {
        $this->verifyResponseHttpStatusCode();
    }

    /**
     * @return TData
     */
    public function data()
    {
    }

    /**
     * @throws WialonException When HTTP status code is not success.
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
}