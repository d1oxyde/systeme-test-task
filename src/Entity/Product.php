<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Money\Money;
use Webmozart\Assert\Assert;

#[ORM\Entity]
class Product
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private(set) ?int $id;

    public function __construct(
        #[ORM\Column]
        private(set) string $name,
        #[ORM\Column(type: 'money')]
        private(set) Money $price,
    ) {
        Assert::notEmpty($name);
        Assert::true($this->price->isPositive());
    }
}
