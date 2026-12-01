<?php

declare(strict_types=1);

namespace WebxUi\Icons\Exceptions;

use RuntimeException;

/**
 * A write of an icon the site will not make, with the reason in plain words — said back to whoever
 * asked: an agent over MCP, a person in the panel. `places` is where the icon stands, when that is
 * the reason (a rename or a delete of an icon in use).
 */
final class IconRefused extends RuntimeException
{
    /**
     * @param  list<array<string, mixed>>  $places
     */
    public function __construct(string $message, public readonly array $places = [])
    {
        parent::__construct($message);
    }
}
