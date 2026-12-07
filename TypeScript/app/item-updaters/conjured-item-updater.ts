import { STANDARD_QUALITY_LOSS_PER_DAY, StandardItemUpdater } from './standard-item-updater';

const CONJURED_QUALITY_LOSS_MULTIPLIER = 2;

/** Conjured items lose quality twice as fast as standard items. */
export class ConjuredItemUpdater extends StandardItemUpdater {
  protected qualityLossPerDay(): number {
    return CONJURED_QUALITY_LOSS_MULTIPLIER * STANDARD_QUALITY_LOSS_PER_DAY;
  }
}
