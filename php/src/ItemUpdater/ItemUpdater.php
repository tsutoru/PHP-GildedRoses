<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;

interface ItemUpdater
{
    public function updateForOneDay(Item $item): void;
}
