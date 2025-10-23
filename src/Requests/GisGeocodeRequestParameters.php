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

namespace Jhamnerx\WialonApiPhp\Requests;

use JsonException;

class GisGeocodeRequestParameters
{
    public function __construct(
        public float $longitude,
        public float $latitude,
        public readonly AddressFormat $addressFormat,
        public int $user_id,
    ) {}

    /**
     * @throws JsonException
     */
    public function urlEncode(): string
    {
        return join('&', [
            'coords=' . urlencode(
                json_encode([['lon' => $this->longitude, 'lat' => $this->latitude]], JSON_THROW_ON_ERROR)
            ),
            'flags=' . urlencode(strval($this->addressFormat->intValue)),
            'uid=' . urlencode(strval($this->user_id)),
        ]);
    }
}
