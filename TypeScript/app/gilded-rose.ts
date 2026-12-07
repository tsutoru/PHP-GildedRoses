import { ItemUpdaterFactory } from './item-updaters/item-updater-factory';

export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name, sellIn, quality) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

export class GildedRose {
  items: Array<Item>;
  private readonly itemUpdaterFactory = new ItemUpdaterFactory();

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality() {
    this.items.forEach(item => {
      this.itemUpdaterFactory.getUpdaterFor(item).updateForOneDay(item);
    });

    return this.items;
  }
}
