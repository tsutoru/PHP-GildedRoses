import type { Item } from '../gilded-rose';
import { ItemUpdater } from './item-updater';

export const MINIMUM_QUALITY = 0;
export const MAXIMUM_QUALITY = 50;

/**
 * Template for every item that ages: each day its quality changes, its sellIn
 * goes down by one, and once the sell-by date has passed its quality changes
 * a second time.
 */
export abstract class PerishableItemUpdater implements ItemUpdater {
  updateForOneDay(item: Item): void {
    this.applyDailyQualityChange(item);
    this.moveOneDayCloserToSellByDate(item);

    if (this.isPastSellByDate(item)) {
      this.applyPastSellByDateQualityChange(item);
    }
  }

  protected abstract applyDailyQualityChange(item: Item): void;

  protected abstract applyPastSellByDateQualityChange(item: Item): void;

  protected increaseQuality(item: Item, amount: number): void {
    const isAlreadyAtMaximumQuality = item.quality >= MAXIMUM_QUALITY;
    if (isAlreadyAtMaximumQuality) {
      return;
    }
    item.quality = Math.min(item.quality + amount, MAXIMUM_QUALITY);
  }

  protected decreaseQuality(item: Item, amount: number): void {
    const isAlreadyAtMinimumQuality = item.quality <= MINIMUM_QUALITY;
    if (isAlreadyAtMinimumQuality) {
      return;
    }
    item.quality = Math.max(item.quality - amount, MINIMUM_QUALITY);
  }

  private moveOneDayCloserToSellByDate(item: Item): void {
    item.sellIn -= 1;
  }

  private isPastSellByDate(item: Item): boolean {
    return item.sellIn < 0;
  }
}
