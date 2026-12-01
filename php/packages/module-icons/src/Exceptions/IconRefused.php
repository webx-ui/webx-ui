<?php

declare(strict_types=1);

namespace WebxUi\Icons\Exceptions;

use RuntimeException;

/**
 * A write of an icon the site will not make, with the reason in plain words — said back to whoever
 * asked: an agent over MCP, a person in the panel. `places` is where the icon stands, when that is
 * the reason (a rename or a delete of an icon in use). `field` is the value it is about — `name`,
 * `svg`, `source`, `license` — for the panel to say it under; null when it is about the whole icon.
 */
final class IconRefused extends RuntimeException
{
    /**
     * @param  list<array<string, mixed>>  $places
     */
    public function __construct(string $message, public readonly array $places = [], public readonly ?string $field = null)
    {
        parent::__construct($message);
    }
}
