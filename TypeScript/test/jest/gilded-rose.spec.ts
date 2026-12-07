import { Item, GildedRose } from '@/gilded-rose';

const AGED_BRIE = 'Aged Brie';
const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const CONJURED_MANA_CAKE = 'Conjured Mana Cake';
const STANDARD_ITEM = '+5 Dexterity Vest';

function itemAfterDays(name: string, sellIn: number, quality: number, numberOfDays = 1): Item {
  const item = new Item(name, sellIn, quality);
  const gildedRose = new GildedRose([item]);
  for (let day = 0; day < numberOfDays; day++) {
    gildedRose.updateQuality();
  }
  return item;
}

describe('Gilded Rose', () => {
  describe('every item', () => {
    it('returns the updated items', () => {
      const items = [new Item(STANDARD_ITEM, 10, 20)];

      const returnedItems = new GildedRose(items).updateQuality();

      expect(returnedItems).toBe(items);
    });

    it('updates each item independently', () => {
      const standardItem = new Item(STANDARD_ITEM, 10, 20);
      const agedBrie = new Item(AGED_BRIE, 10, 20);

      new GildedRose([standardItem, agedBrie]).updateQuality();

      expect(standardItem.quality).toBe(19);
      expect(agedBrie.quality).toBe(21);
    });

    it('does nothing when there are no items', () => {
      expect(new GildedRose().updateQuality()).toEqual([]);
    });
  });

  describe('standard item', () => {
    it('loses one sellIn and one quality per day', () => {
      const item = itemAfterDays(STANDARD_ITEM, 10, 20);

      expect(item.sellIn).toBe(9);
      expect(item.quality).toBe(19);
    });

    it('loses quality twice as fast once the sell-by date has passed', () => {
      const item = itemAfterDays(STANDARD_ITEM, 0, 20);

      expect(item.sellIn).toBe(-1);
      expect(item.quality).toBe(18);
    });

    it.each([
      ['is already at zero', 0, 0],
      ['would drop below zero after the sell-by date', 0, 1],
    ])('never has a negative quality when its quality %s', (_situation, sellIn, quality) => {
      expect(itemAfterDays(STANDARD_ITEM, sellIn, quality).quality).toBe(0);
    });
  });

  describe('Aged Brie', () => {
    it('gains one quality per day', () => {
      expect(itemAfterDays(AGED_BRIE, 10, 20).quality).toBe(21);
    });

    it('gains quality twice as fast once the sell-by date has passed', () => {
      expect(itemAfterDays(AGED_BRIE, 0, 20).quality).toBe(22);
    });

    it.each([
      ['reaches the maximum', 10, 49],
      ['is already at the maximum', 10, 50],
      ['would pass the maximum after the sell-by date', 0, 49],
    ])('never has a quality above 50 when its quality %s', (_situation, sellIn, quality) => {
      expect(itemAfterDays(AGED_BRIE, sellIn, quality).quality).toBe(50);
    });
  });

  describe('Sulfuras', () => {
    it.each([
      ['before the sell-by date', 5],
      ['on the sell-by date', 0],
      ['after the sell-by date', -1],
    ])('never changes %s', (_situation, sellIn) => {
      const item = itemAfterDays(SULFURAS, sellIn, 80, 10);

      expect(item.sellIn).toBe(sellIn);
      expect(item.quality).toBe(80);
    });
  });

  describe('Backstage passes', () => {
    it.each([
      ['more than 10 days before the concert', 11, 1],
      ['10 days before the concert', 10, 2],
      ['6 days before the concert', 6, 2],
      ['5 days before the concert', 5, 3],
      ['1 day before the concert', 1, 3],
    ])('gain the right quality %s', (_situation, sellIn, expectedQualityGain) => {
      expect(itemAfterDays(BACKSTAGE_PASS, sellIn, 20).quality).toBe(20 + expectedQualityGain);
    });

    it('become worthless once the concert is over', () => {
      expect(itemAfterDays(BACKSTAGE_PASS, 0, 40).quality).toBe(0);
    });

    it('never have a quality above 50', () => {
      expect(itemAfterDays(BACKSTAGE_PASS, 5, 49).quality).toBe(50);
    });
  });

  describe('Conjured items', () => {
    it('lose two quality per day, twice as fast as standard items', () => {
      const item = itemAfterDays(CONJURED_MANA_CAKE, 10, 20);

      expect(item.sellIn).toBe(9);
      expect(item.quality).toBe(18);
    });

    it('lose four quality per day once the sell-by date has passed', () => {
      expect(itemAfterDays(CONJURED_MANA_CAKE, 0, 20).quality).toBe(16);
    });

    it.each([
      ['is already at zero', 5, 0],
      ['is one before zero', 5, 1],
      ['would drop below zero after the sell-by date', 0, 3],
    ])('never have a negative quality when their quality %s', (_situation, sellIn, quality) => {
      expect(itemAfterDays(CONJURED_MANA_CAKE, sellIn, quality).quality).toBe(0);
    });
  });
});
