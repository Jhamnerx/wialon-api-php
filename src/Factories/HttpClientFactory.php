<?php

/**
 * jhamnerx/wialon-api-php
 *
 * Wialon API client.
 *
 * @author Jhamner
 * @copyright 2025 Jhamner
 * @license https://github.com/jhamnerx/wialon-api-php/blob/main/LICENSE MIT License
 */

declare(strict_types=1);

namespace Jhamnerx\WialonApiPhp\Factories;

use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientInterface;

class HttpClientFactory
{
    public function make(): ClientInterface
    {
        return Psr18ClientDiscovery::find();
    }
}
