<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

/**
 * Template for every item that ages: each day its quality changes, its sellIn
 * goes down by one, and once the sell-by date has passed its quality changes
 * a second time.
 */
abstract class PerishableItemUpdater implements ItemUpdater
{
    public const MINIMUM_QUALITY = 0;
    public const MAXIMUM_QUALITY = 50;

    public function updateForOneDay(Item $item): void
    {
        $this->applyDailyQualityChange($item);
        $this->moveOneDayCloserToSellByDate($item);

        if ($this->isPastSellByDate($item)) {
            $this->applyPastSellByDateQualityChange($item);
        }
    }

    abstract protected function applyDailyQualityChange(Item $item): void;

    abstract protected function applyPastSellByDateQualityChange(Item $item): void;

    protected function increaseQuality(Item $item, int $amount): void
    {
        $isAlreadyAtMaximumQuality = $item->quality >= self::MAXIMUM_QUALITY;
        if ($isAlreadyAtMaximumQuality) {
            return;
        }
        $item->quality = min($item->quality + $amount, self::MAXIMUM_QUALITY);
    }

    protected function decreaseQuality(Item $item, int $amount): void
    {
        $isAlreadyAtMinimumQuality = $item->quality <= self::MINIMUM_QUALITY;
        if ($isAlreadyAtMinimumQuality) {
            return;
        }
        $item->quality = max($item->quality - $amount, self::MINIMUM_QUALITY);
    }

    private function moveOneDayCloserToSellByDate(Item $item): void
    {
        $item->sellIn -= 1;
    }

    private function isPastSellByDate(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}
