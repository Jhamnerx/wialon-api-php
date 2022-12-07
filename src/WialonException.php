<?php

declare(strict_types=1);

namespace Xint0\WialonPhp;

/**
 * Exception thrown if a Wialon client error occurs.
 */
class WialonException extends \RuntimeException
{
    /**
     * Create exception to be thrown when client does not have a session ID.
     *
     * @return static
     */
    public static function noSessionException(): self
    {
        return new self('Client does not have session ID.');
    }
}