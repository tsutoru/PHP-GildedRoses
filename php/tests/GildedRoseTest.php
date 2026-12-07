<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const STANDARD_ITEM = '+5 Dexterity Vest';
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_MANA_CAKE = 'Conjured Mana Cake';

    private function itemAfterDays(string $name, int $sellIn, int $quality, int $numberOfDays = 1): Item
    {
        $item = new Item($name, $sellIn, $quality);
        $gildedRose = new GildedRose([$item]);
        for ($day = 0; $day < $numberOfDays; $day++) {
            $gildedRose->updateQuality();
        }
        return $item;
    }

    public function testEachItemIsUpdatedIndependently(): void
    {
        $standardItem = new Item(self::STANDARD_ITEM, 10, 20);
        $agedBrie = new Item(self::AGED_BRIE, 10, 20);

        (new GildedRose([$standardItem, $agedBrie]))->updateQuality();

        $this->assertSame(19, $standardItem->quality);
        $this->assertSame(21, $agedBrie->quality);
    }

    public function testNothingHappensWhenThereAreNoItems(): void
    {
        (new GildedRose([]))->updateQuality();

        $this->addToAssertionCount(1);
    }

    public function testStandardItemLosesOneSellInAndOneQualityPerDay(): void
    {
        $item = $this->itemAfterDays(self::STANDARD_ITEM, 10, 20);

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testStandardItemLosesQualityTwiceAsFastOnceTheSellByDateHasPassed(): void
    {
        $item = $this->itemAfterDays(self::STANDARD_ITEM, 0, 20);

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    /**
     * @dataProvider situationsWhereStandardQualityMustStayAtZero
     */
    public function testStandardItemNeverHasANegativeQuality(int $sellIn, int $quality): void
    {
        $this->assertSame(0, $this->itemAfterDays(self::STANDARD_ITEM, $sellIn, $quality)->quality);
    }

    public static function situationsWhereStandardQualityMustStayAtZero(): array
    {
        return [
            'quality is already zero' => [0, 0],
            'quality would drop below zero after the sell-by date' => [0, 1],
        ];
    }

    public function testAgedBrieGainsOneQualityPerDay(): void
    {
        $this->assertSame(21, $this->itemAfterDays(self::AGED_BRIE, 10, 20)->quality);
    }

    public function testAgedBrieGainsQualityTwiceAsFastOnceTheSellByDateHasPassed(): void
    {
        $this->assertSame(22, $this->itemAfterDays(self::AGED_BRIE, 0, 20)->quality);
    }

    /**
     * @dataProvider situationsWhereAgedBrieMustStayAtMaximumQuality
     */
    public function testAgedBrieNeverHasAQualityAboveFifty(int $sellIn, int $quality): void
    {
        $this->assertSame(50, $this->itemAfterDays(self::AGED_BRIE, $sellIn, $quality)->quality);
    }

    public static function situationsWhereAgedBrieMustStayAtMaximumQuality(): array
    {
        return [
            'quality reaches the maximum' => [10, 49],
            'quality is already at the maximum' => [10, 50],
            'quality would pass the maximum after the sell-by date' => [0, 49],
        ];
    }

    /**
     * @dataProvider sellByDatesOfSulfuras
     */
    public function testSulfurasNeverChanges(int $sellIn): void
    {
        $item = $this->itemAfterDays(self::SULFURAS, $sellIn, 80, 10);

        $this->assertSame($sellIn, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public static function sellByDatesOfSulfuras(): array
    {
        return [
            'before the sell-by date' => [5],
            'on the sell-by date' => [0],
            'after the sell-by date' => [-1],
        ];
    }

    /**
     * @dataProvider daysLeftBeforeConcertAndExpectedQualityGain
     */
    public function testBackstagePassesGainTheRightQuality(int $daysLeftBeforeConcert, int $expectedQualityGain): void
    {
        $item = $this->itemAfterDays(self::BACKSTAGE_PASS, $daysLeftBeforeConcert, 20);

        $this->assertSame(20 + $expectedQualityGain, $item->quality);
    }

    public static function daysLeftBeforeConcertAndExpectedQualityGain(): array
    {
        return [
            'more than 10 days before the concert' => [11, 1],
            '10 days before the concert' => [10, 2],
            '6 days before the concert' => [6, 2],
            '5 days before the concert' => [5, 3],
            '1 day before the concert' => [1, 3],
        ];
    }

    public function testBackstagePassesBecomeWorthlessOnceTheConcertIsOver(): void
    {
        $this->assertSame(0, $this->itemAfterDays(self::BACKSTAGE_PASS, 0, 40)->quality);
    }

    public function testBackstagePassesNeverHaveAQualityAboveFifty(): void
    {
        $this->assertSame(50, $this->itemAfterDays(self::BACKSTAGE_PASS, 5, 49)->quality);
    }

    public function testConjuredItemsLoseTwoQualityPerDay(): void
    {
        $item = $this->itemAfterDays(self::CONJURED_MANA_CAKE, 10, 20);

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testConjuredItemsLoseFourQualityPerDayOnceTheSellByDateHasPassed(): void
    {
        $this->assertSame(16, $this->itemAfterDays(self::CONJURED_MANA_CAKE, 0, 20)->quality);
    }

    /**
     * @dataProvider situationsWhereConjuredQualityMustStayAtZero
     */
    public function testConjuredItemsNeverHaveANegativeQuality(int $sellIn, int $quality): void
    {
        $this->assertSame(0, $this->itemAfterDays(self::CONJURED_MANA_CAKE, $sellIn, $quality)->quality);
    }

    public static function situationsWhereConjuredQualityMustStayAtZero(): array
    {
        return [
            'quality is already zero' => [5, 0],
            'quality is one before zero' => [5, 1],
            'quality would drop below zero after the sell-by date' => [0, 3],
        ];
    }
}
