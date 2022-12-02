<?php

declare(strict_types=1);

namespace Xint0\WialonPhp\Factories;

use Http\Discovery\HttpClientDiscovery;
use Psr\Http\Client\ClientInterface;

class HttpClientFactory
{
    public function make(): ClientInterface
    {
        return HttpClientDiscovery::find();
    }
}