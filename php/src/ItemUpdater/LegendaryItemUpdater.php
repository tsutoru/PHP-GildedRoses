<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * Legendary items such as Sulfuras never have to be sold and never lose quality.
 */
final class LegendaryItemUpdater implements ItemUpdater
{
    public function updateForOneDay(Item $item): void
    {
        // Nothing changes, neither sellIn nor quality.
    }
}
