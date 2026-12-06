<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

abstract class AbstractItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;
    protected const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $item->sellIn--;
        $this->updateQuality($item);
    }

    abstract protected function updateQuality(Item $item): void;

    protected function increaseQuality(Item $item, int $amount = 1): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = min(self::MAX_QUALITY, $item->quality + $amount);
        }
    }

    protected function decreaseQuality(Item $item, int $amount = 1): void
    {
        $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
    }
}