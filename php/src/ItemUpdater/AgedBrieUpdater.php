<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

final class AgedBrieUpdater extends PerishableItemUpdater
{
    private const QUALITY_GAIN_PER_DAY = 1;

    protected function applyDailyQualityChange(Item $item): void
    {
        $this->increaseQuality($item, self::QUALITY_GAIN_PER_DAY);
    }

    protected function applyPastSellByDateQualityChange(Item $item): void
    {
        $this->increaseQuality($item, self::QUALITY_GAIN_PER_DAY);
    }
}
