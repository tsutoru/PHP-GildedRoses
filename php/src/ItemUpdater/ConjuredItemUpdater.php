<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

/**
 * Conjured items lose quality twice as fast as standard items.
 */
final class ConjuredItemUpdater extends StandardItemUpdater
{
    private const CONJURED_QUALITY_LOSS_MULTIPLIER = 2;

    protected function qualityLossPerDay(): int
    {
        return self::CONJURED_QUALITY_LOSS_MULTIPLIER * self::STANDARD_QUALITY_LOSS_PER_DAY;
    }
}
