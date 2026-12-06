<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ConjuredItemUpdater extends AbstractItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        $this->decreaseQuality($item, $item->sellIn < 0 ? 4 : 2);
    }
}