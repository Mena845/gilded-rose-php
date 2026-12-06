<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassUpdater extends AbstractItemUpdater
{
    protected function updateQuality(Item $item): void
    {
        if ($item->sellIn < 0) {
            $item->quality = self::MIN_QUALITY;

            return;
        }

        // sellIn a déjà été décrémenté
        $this->increaseQuality($item, match (true) {
            $item->sellIn < 5 => 3,
            $item->sellIn < 10 => 2,
            default => 1,
        });
    }
}