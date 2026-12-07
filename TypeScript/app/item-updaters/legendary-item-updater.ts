import { ItemUpdater } from './item-updater';

/** Legendary items such as Sulfuras never have to be sold and never lose quality. */
export class LegendaryItemUpdater implements ItemUpdater {
  updateForOneDay(): void {
    // Nothing changes, neither sellIn nor quality.
  }
}
