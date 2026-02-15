<?php

declare(strict_types=1);

namespace App\Tests\Support\Helper;

use App\Entity\Product;
use Codeception\Lib\Interfaces\DependsOnModule;
use Codeception\Module;
use Codeception\Module\Doctrine;
use Money\Money;

class ProductHelper extends Module implements DependsOnModule
{
    private Doctrine $doctrine;

    public function _depends(): array
    {
        return [Doctrine::class];
    }

    public function _inject(Doctrine $doctrine): void
    {
        $this->doctrine = $doctrine;
    }

    public function haveProduct(string $name, Money $money): Product
    {
        $product = new Product($name, $money);

        $this->doctrine->haveInRepository($product);

        return $product;
    }
}
