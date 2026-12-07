import type { Item } from '../gilded-rose';
import { PerishableItemUpdater } from './perishable-item-updater';

const QUALITY_GAIN_PER_DAY = 1;

export class AgedBrieUpdater extends PerishableItemUpdater {
  protected applyDailyQualityChange(item: Item): void {
    this.increaseQuality(item, QUALITY_GAIN_PER_DAY);
  }

  protected applyPastSellByDateQualityChange(item: Item): void {
    this.increaseQuality(item, QUALITY_GAIN_PER_DAY);
  }
}
