export const AGED_BRIE_NAME = 'Aged Brie';
export const BACKSTAGE_PASS_NAME = 'Backstage passes to a TAFKAL80ETC concert';
export const SULFURAS_NAME = 'Sulfuras, Hand of Ragnaros';

const CONJURED_NAME_PREFIX = 'Conjured';

// indexOf instead of startsWith: this project compiles to ES5, which has no startsWith.
export function isConjuredItemName(itemName: string): boolean {
  return itemName.indexOf(CONJURED_NAME_PREFIX) === 0;
}
