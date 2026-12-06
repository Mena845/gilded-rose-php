<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class ItemUpdaterFactory
{
    public const AGED_BRIE = 'Aged Brie';
    public const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';
    public const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    public const CONJURED_PREFIX = 'Conjured';

    public function forItem(Item $item): ItemUpdater
    {
        return match (true) {
            $item->name === self::AGED_BRIE => new AgedBrieUpdater(),
            $item->name === self::BACKSTAGE_PASS => new BackstagePassUpdater(),
            $item->name === self::SULFURAS => new SulfurasUpdater(),
            str_starts_with($item->name, self::CONJURED_PREFIX) => new ConjuredItemUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}