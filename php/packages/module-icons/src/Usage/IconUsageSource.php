<?php

declare(strict_types=1);

namespace WebxUi\Icons\Usage;

/**
 * One way of finding where icons stand (SITE_ICONS §8.2), tagged {@see IconUsage::TAG}.
 *
 * The module cannot know every place a site keeps an icon's name — a block's field, a template,
 * a setting — so the answer is put together from sources, the way the media library finds its
 * files. Versions and the journal are not places: nothing is drawn from them.
 */
interface IconUsageSource
{
    /**
     * @param  list<string>  $names
     * @return iterable<int, IconPlace>
     */
    public function find(array $names): iterable;

    /**
     * The cache groups a change of this source's places moves: the counts of the list are kept
     * until one of them does.
     *
     * @return list<string>
     */
    public function groups(): array;
}
