<?php

/*
 * xint0/wialon-php
 *
 * Wialon API client
 *
 * Copyright (c) 2023. Rogelio Jacinto
 */

declare(strict_types=1);

namespace Xint0\WialonPhp\Responses;

use JsonException;
use Psr\Http\Message\ResponseInterface;
use Throwable;

/**
 * The response of the GIS intelligent search request.
 *
 * When request is successful {@see GisIntelligentSearchResponse::isSuccess()} returns `true` and
 * {@see GisIntelligentSearchResponse::data()} returns a read-only list of GIS intelligent search result items.
 *
 * When request fails {@see GisIntelligentSearchResponse::isSuccess()} returns `false`. If the request resulted in a
 * service error then {@see GisIntelligentSearchResponse::serviceError()} returns the error code. If the request failed
 * due to an exception then {@see GisIntelligentSearchResponse::source()} returns the exception.
 */
class GisIntelligentSearchResponse
{
    /**
     * @var GisIntelligentSearchItems|null The GIS intelligent search results read-only list; `null` when request is
     * not successful.
     */
    public readonly ?GisIntelligentSearchItems $data;

    /** @var int|null The HTTP response code; `null` when response is unavailable. */
    public readonly ?int $http_code;

    /** @var bool Indicates whether the request was successful or not. */
    public readonly bool $is_success;

    /** @var int|null The service error code when request results in service error, `null` otherwise. */
    public readonly ?int $service_error;

    public function __construct(public readonly Throwable|ResponseInterface $source)
    {
        if ($source instanceof Throwable) {
            $this->data = null;
            $this->http_code = null;
            $this->is_success = false;
            $this->service_error = null;
            return;
        }

        $this->http_code = $this->source->getStatusCode();
        $decoded_response_body = $this->http_code === 200 ? $this->decodeResponseBody($source) : null;
        if ($this->http_code !== 200 || $decoded_response_body === null) {
            $this->service_error = null;
            $this->data = null;
            $this->is_success = false;
            return;
        }

        $this->service_error = $this->serviceErrorFromDecodedResponse($decoded_response_body);
        $this->data = null === $this->service_error ? $this->parseDecodedResponse($decoded_response_body) : null;
        $this->is_success = $this->service_error === null && $this->data !== null;
    }

    /**
     * Returns the read-only list of GIS intelligent search result items; returns `null` when request is not successful
     * or result could not be parsed.
     */
    public function data(): ?GisIntelligentSearchItems
    {
        return $this->data;
    }

    /**
     * Returns the HTTP response code; returns `null` when HTTP response is not available (e.g. network error).
     */
    public function httpCode(): ?int
    {
        return $this->http_code;
    }

    /**
     * Returns a value indicating if the request was successful.
     */
    public function isSuccess(): bool
    {
        return $this->is_success;
    }

    /**
     * Returns the error code returned by the service; returns `null` when request is successful or service error is
     * not available.
     */
    public function serviceError(): ?int
    {
        return $this->service_error;
    }

    /**
     * Returns either the HTTP response received or the exception thrown while processing the HTTP request.
     */
    public function source(): Throwable|ResponseInterface
    {
        return $this->source;
    }

    protected function decodeResponseBody(ResponseInterface $response): ?array
    {
        $raw_body = (string)$response->getBody();
        try {
            return json_decode($raw_body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }
    }

    protected function serviceErrorFromDecodedResponse(array $response): ?int
    {
        return array_key_exists('error', $response) ? intval($response['error']) : null;
    }

    protected function parseDecodedResponse(array $response): ?GisIntelligentSearchItems
    {
        $items = array_merge(...array_filter(array_map(
            fn ($item) => is_array($item) && array_key_exists('items', $item) ? $item['items'] : null,
            $response,
        )));
        $items = array_map(function ($item) {
            $item['latitude'] = $item['y'];
            unset($item['y']);
            $item['longitude'] = $item['x'];
            unset($item['x']);
            return $item;
        }, $items);
        return new GisIntelligentSearchItems(...array_map(fn ($item) => new GisIntelligentSearchItem($item), $items));
    }
}
