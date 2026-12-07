import type { Item } from '../gilded-rose';
import { MINIMUM_QUALITY, PerishableItemUpdater } from './perishable-item-updater';

const NORMAL_QUALITY_GAIN = 1;
const QUALITY_GAIN_WHEN_CONCERT_IS_CLOSE = 2;
const QUALITY_GAIN_WHEN_CONCERT_IS_VERY_CLOSE = 3;

const CONCERT_IS_CLOSE_WITHIN_DAYS = 10;
const CONCERT_IS_VERY_CLOSE_WITHIN_DAYS = 5;

export class BackstagePassUpdater extends PerishableItemUpdater {
  protected applyDailyQualityChange(item: Item): void {
    this.increaseQuality(item, this.qualityGainFor(item.sellIn));
  }

  protected applyPastSellByDateQualityChange(item: Item): void {
    item.quality = MINIMUM_QUALITY;
  }

  private qualityGainFor(daysLeftBeforeConcert: number): number {
    if (daysLeftBeforeConcert <= CONCERT_IS_VERY_CLOSE_WITHIN_DAYS) {
      return QUALITY_GAIN_WHEN_CONCERT_IS_VERY_CLOSE;
    }
    if (daysLeftBeforeConcert <= CONCERT_IS_CLOSE_WITHIN_DAYS) {
      return QUALITY_GAIN_WHEN_CONCERT_IS_CLOSE;
    }
    return NORMAL_QUALITY_GAIN;
  }
}
