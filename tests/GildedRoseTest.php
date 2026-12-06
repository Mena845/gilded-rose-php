<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const BRIE = 'Aged Brie';
    private const PASS = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private function update(string $name, int $sellIn, int $quality, int $days = 1): Item
    {
        $item = new Item($name, $sellIn, $quality);
        $shop = new GildedRose([$item]);
        for ($i = 0; $i < $days; $i++) {
            $shop->updateQuality();
        }

        return $item;
    }

    public function testNameIsUnchanged(): void
    {
        $this->assertSame('foo', $this->update('foo', 5, 5)->name);
    }

    public function testNormalItemLosesOneQualityAndOneDay(): void
    {
        $item = $this->update('foo', 10, 20);
        $this->assertSame(9, $item->sellIn);
        $this->assertSame(19, $item->quality);
    }

    public function testNormalItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $this->assertSame(18, $this->update('foo', 0, 20)->quality);
    }

    public function testQualityIsNeverNegative(): void
    {
        $this->assertSame(0, $this->update('foo', 5, 0)->quality);
        $this->assertSame(0, $this->update('foo', 0, 1)->quality);
    }

    public function testAgedBrieIncreasesInQuality(): void
    {
        $this->assertSame(11, $this->update(self::BRIE, 5, 10)->quality);
    }

    public function testAgedBrieIncreasesTwiceAsFastAfterSellDate(): void
    {
        $this->assertSame(12, $this->update(self::BRIE, 0, 10)->quality);
    }

    public function testQualityNeverExceedsFifty(): void
    {
        $this->assertSame(50, $this->update(self::BRIE, 5, 50)->quality);
        $this->assertSame(50, $this->update(self::BRIE, 0, 49)->quality);
        $this->assertSame(50, $this->update(self::PASS, 3, 49)->quality);
    }

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->update(self::SULFURAS, 5, 80, 10);
        $this->assertSame(5, $item->sellIn);
        $this->assertSame(80, $item->quality);

        $item = $this->update(self::SULFURAS, -1, 80);
        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(80, $item->quality);
    }

    public function testBackstagePassIncreasesByOneMoreThanTenDaysBefore(): void
    {
        $this->assertSame(21, $this->update(self::PASS, 11, 20)->quality);
    }

    public function testBackstagePassIncreasesByTwoWithTenDaysOrLess(): void
    {
        $this->assertSame(22, $this->update(self::PASS, 10, 20)->quality);
        $this->assertSame(22, $this->update(self::PASS, 6, 20)->quality);
    }

    public function testBackstagePassIncreasesByThreeWithFiveDaysOrLess(): void
    {
        $this->assertSame(23, $this->update(self::PASS, 5, 20)->quality);
        $this->assertSame(23, $this->update(self::PASS, 1, 20)->quality);
    }

    public function testBackstagePassDropsToZeroAfterConcert(): void
    {
        $this->assertSame(0, $this->update(self::PASS, 0, 40)->quality);
    }

    public function testConjuredItemDegradesTwiceAsFast(): void
    {
        $item = $this->update('Conjured Mana Cake', 10, 20);
        $this->assertSame(9, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testConjuredItemDegradesTwiceAsFastAfterSellDate(): void
    {
        $this->assertSame(16, $this->update('Conjured Mana Cake', 0, 20)->quality);
    }

    public function testConjuredItemQualityIsNeverNegative(): void
    {
        $this->assertSame(0, $this->update('Conjured Mana Cake', 5, 1)->quality);
        $this->assertSame(0, $this->update('Conjured Mana Cake', 0, 3)->quality);
    }

    public function testUpdatesEveryItemOfTheShop(): void
    {
        $items = [new Item('foo', 1, 1), new Item(self::BRIE, 1, 1)];
        (new GildedRose($items))->updateQuality();
        $this->assertSame(0, $items[0]->quality);
        $this->assertSame(2, $items[1]->quality);
    }
}