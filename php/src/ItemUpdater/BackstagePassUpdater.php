<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

final class BackstagePassUpdater extends PerishableItemUpdater
{
    private const NORMAL_QUALITY_GAIN = 1;
    private const QUALITY_GAIN_WHEN_CONCERT_IS_CLOSE = 2;
    private const QUALITY_GAIN_WHEN_CONCERT_IS_VERY_CLOSE = 3;

    private const CONCERT_IS_CLOSE_WITHIN_DAYS = 10;
    private const CONCERT_IS_VERY_CLOSE_WITHIN_DAYS = 5;

    protected function applyDailyQualityChange(Item $item): void
    {
        $this->increaseQuality($item, $this->qualityGainFor($item->sellIn));
    }

    protected function applyPastSellByDateQualityChange(Item $item): void
    {
        $item->quality = self::MINIMUM_QUALITY;
    }

    private function qualityGainFor(int $daysLeftBeforeConcert): int
    {
        if ($daysLeftBeforeConcert <= self::CONCERT_IS_VERY_CLOSE_WITHIN_DAYS) {
            return self::QUALITY_GAIN_WHEN_CONCERT_IS_VERY_CLOSE;
        }
        if ($daysLeftBeforeConcert <= self::CONCERT_IS_CLOSE_WITHIN_DAYS) {
            return self::QUALITY_GAIN_WHEN_CONCERT_IS_CLOSE;
        }
        return self::NORMAL_QUALITY_GAIN;
    }
}
