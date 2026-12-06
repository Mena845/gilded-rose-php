<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;
use Tests\Legacy\LegacyGildedRose;

class GoldenMasterTest extends TestCase
{
    public function testRefactoredCodeBehavesLikeLegacyCode(): void
    {
        $names = ['foo', 'Aged Brie', 'Backstage passes to a TAFKAL80ETC concert', 'Sulfuras, Hand of Ragnaros'];
        $checked = 0;

        foreach ($names as $name) {
            $qualities = $name === 'Sulfuras, Hand of Ragnaros' ? [80] : range(0, 50);
            foreach ($qualities as $quality) {
                foreach (range(-3, 25) as $sellIn) {
                    $legacy = new Item($name, $sellIn, $quality);
                    $new = new Item($name, $sellIn, $quality);
                    $legacyShop = new LegacyGildedRose([$legacy]);
                    $newShop = new GildedRose([$new]);

                    for ($day = 1; $day <= 30; $day++) {
                        $legacyShop->updateQuality();
                        $newShop->updateQuality();
                        $this->assertSame((string) $legacy, (string) $new, "Écart pour $name ($sellIn, $quality) au jour $day");
                        $checked++;
                    }
                }
            }
        }

        $this->assertGreaterThan(10000, $checked);
    }
}