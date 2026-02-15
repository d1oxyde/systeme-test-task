<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Product;
use InvalidArgumentException;
use Money\Money;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function testEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Product(
            name: '',
            price: Money::EUR(100),
        );
    }

    public function testNegativePrice(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Product(
            name: 'Nokia 3310',
            price: Money::EUR(-1),
        );
    }

    public function testCreate(): void
    {
        $name = 'Nokia 3310';
        $price = Money::EUR(1);

        $product = new Product($name, $price);

        $this->assertEquals($name, $product->name);
        $this->assertEquals($price, $product->price);
    }
}
