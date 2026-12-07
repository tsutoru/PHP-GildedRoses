<?php

declare(strict_types=1);

namespace GildedRose;

final class ItemName
{
    public const AGED_BRIE = 'Aged Brie';
    public const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    public const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED_PREFIX = 'Conjured';

    public static function isConjured(string $itemName): bool
    {
        return str_starts_with($itemName, self::CONJURED_PREFIX);
    }
}
