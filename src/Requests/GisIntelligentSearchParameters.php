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

class GisIntelligentSearchParameters
{
    public function __construct(
        public readonly string $phrase,
        public readonly int $userId,
        public readonly int $count = 10,
        public readonly int $indexFrom = 0,
    ) {}

    public function urlEncode(): string
    {
        return 'phrase=' . urlencode($this->phrase) . '&count=' . $this->count .
            ($this->indexFrom > 0 ? '&indexFrom=' . $this->indexFrom : '') .
            '&uid=' . $this->userId;
    }
}
