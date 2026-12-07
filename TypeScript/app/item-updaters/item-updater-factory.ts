import type { Item } from '../gilded-rose';
import { AGED_BRIE_NAME, BACKSTAGE_PASS_NAME, SULFURAS_NAME, isConjuredItemName } from '../item-names';
import { AgedBrieUpdater } from './aged-brie-updater';
import { BackstagePassUpdater } from './backstage-pass-updater';
import { ConjuredItemUpdater } from './conjured-item-updater';
import { ItemUpdater } from './item-updater';
import { LegendaryItemUpdater } from './legendary-item-updater';
import { StandardItemUpdater } from './standard-item-updater';

export class ItemUpdaterFactory {
  private readonly agedBrieUpdater = new AgedBrieUpdater();
  private readonly backstagePassUpdater = new BackstagePassUpdater();
  private readonly conjuredItemUpdater = new ConjuredItemUpdater();
  private readonly legendaryItemUpdater = new LegendaryItemUpdater();
  private readonly standardItemUpdater = new StandardItemUpdater();

  getUpdaterFor(item: Item): ItemUpdater {
    if (item.name === AGED_BRIE_NAME) {
      return this.agedBrieUpdater;
    }
    if (item.name === BACKSTAGE_PASS_NAME) {
      return this.backstagePassUpdater;
    }
    if (item.name === SULFURAS_NAME) {
      return this.legendaryItemUpdater;
    }
    if (isConjuredItemName(item.name)) {
      return this.conjuredItemUpdater;
    }
    return this.standardItemUpdater;
  }
}
