<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

class StandardItemUpdater extends PerishableItemUpdater
{
    public const STANDARD_QUALITY_LOSS_PER_DAY = 1;

    protected function applyDailyQualityChange(Item $item): void
    {
        $this->decreaseQuality($item, $this->qualityLossPerDay());
    }

    protected function applyPastSellByDateQualityChange(Item $item): void
    {
        $this->decreaseQuality($item, $this->qualityLossPerDay());
    }

    protected function qualityLossPerDay(): int
    {
        return self::STANDARD_QUALITY_LOSS_PER_DAY;
    }
}
