<?php

declare(strict_types=1);

namespace Xint0\WialonPhp\Factories;

use Psr\Http\Message\RequestInterface;

class RequestFactory
{
    private const DEFAULT_BASE_URI = 'https://hst-api.wialon.com/wialon/ajax.html';

    protected string $baseUri;

    public function __construct(?string $baseUri = null)
    {
        $this->baseUri = $baseUri ?? self::DEFAULT_BASE_URI;
    }

    public function makeLoginRequest(string $token): RequestInterface
    {

    }

    public function baseUri(): string
    {
        return $this->baseUri;
    }
}