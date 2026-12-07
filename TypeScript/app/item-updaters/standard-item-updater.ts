import type { Item } from '../gilded-rose';
import { PerishableItemUpdater } from './perishable-item-updater';

export const STANDARD_QUALITY_LOSS_PER_DAY = 1;

export class StandardItemUpdater extends PerishableItemUpdater {
  protected applyDailyQualityChange(item: Item): void {
    this.decreaseQuality(item, this.qualityLossPerDay());
  }

  protected applyPastSellByDateQualityChange(item: Item): void {
    this.decreaseQuality(item, this.qualityLossPerDay());
  }

  protected qualityLossPerDay(): number {
    return STANDARD_QUALITY_LOSS_PER_DAY;
  }
}
