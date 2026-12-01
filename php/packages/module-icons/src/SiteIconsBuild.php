<?php

declare(strict_types=1);

namespace WebxUi\Icons;

/**
 * What a build of the site's icons did ({@see SiteIconsBuilder::build()}).
 */
final readonly class SiteIconsBuild
{
    /**
     * @param  bool  $written  Whether the manifest was written; false when it already said the same.
     * @param  string|null  $hash  The sprite's hash; null when the site has no icons.
     * @param  int  $icons  How many icons the sprite has.
     * @param  array<string, string>  $skipped  The rows the white list refused, by name, with why.
     */
    public function __construct(
        public bool $written,
        public ?string $hash,
        public int $icons,
        public array $skipped,
    ) {}
}
