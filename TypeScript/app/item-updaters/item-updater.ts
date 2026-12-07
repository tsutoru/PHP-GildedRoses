import type { Item } from '../gilded-rose';

export interface ItemUpdater {
  updateForOneDay(item: Item): void;
}
