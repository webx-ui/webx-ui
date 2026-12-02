<?php

declare(strict_types=1);

namespace WebxUi\Icons;

use WebxUi\Icons\Models\SiteIcon;

/**
 * What a write of an icon did, or would on a dry run.
 */
final readonly class SiteIconWrite
{
    /**
     * @param  SiteIcon  $icon  Saved, or as it would be saved.
     * @param  list<string>  $dropped  What the white list cut that could have done something: `<script>`, `onload`.
     * @param  int  $recoloured  Literal colours made `currentColor`.
     * @param  bool  $changed  False when the icon already was what was sent: nothing written.
     * @param  string|null  $sprite  The sprite's address after the write; null on a dry run or with no icons.
     */
    public function __construct(
        public SiteIcon $icon,
        public array $dropped,
        public int $recoloured,
        public bool $changed,
        public ?string $sprite,
    ) {}
}
