<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterFactory;

final class GildedRose
{
    private ItemUpdaterFactory $factory;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items,
        ?ItemUpdaterFactory $factory = null
    ) {
        $this->factory = $factory ?? new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->factory->forItem($item)->update($item);
        }
    }
}