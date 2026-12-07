<?php

declare(strict_types=1);

namespace GildedRose\ItemUpdater;

use GildedRose\Item;
use GildedRose\ItemName;

final class ItemUpdaterFactory
{
    private AgedBrieUpdater $agedBrieUpdater;
    private BackstagePassUpdater $backstagePassUpdater;
    private ConjuredItemUpdater $conjuredItemUpdater;
    private LegendaryItemUpdater $legendaryItemUpdater;
    private StandardItemUpdater $standardItemUpdater;

    public function __construct()
    {
        $this->agedBrieUpdater = new AgedBrieUpdater();
        $this->backstagePassUpdater = new BackstagePassUpdater();
        $this->conjuredItemUpdater = new ConjuredItemUpdater();
        $this->legendaryItemUpdater = new LegendaryItemUpdater();
        $this->standardItemUpdater = new StandardItemUpdater();
    }

    public function getUpdaterFor(Item $item): ItemUpdater
    {
        if ($item->name === ItemName::AGED_BRIE) {
            return $this->agedBrieUpdater;
        }
        if ($item->name === ItemName::BACKSTAGE_PASS) {
            return $this->backstagePassUpdater;
        }
        if ($item->name === ItemName::SULFURAS) {
            return $this->legendaryItemUpdater;
        }
        if (ItemName::isConjured($item->name)) {
            return $this->conjuredItemUpdater;
        }
        return $this->standardItemUpdater;
    }
}
