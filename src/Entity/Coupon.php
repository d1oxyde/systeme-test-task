<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Webmozart\Assert\Assert;

#[ORM\Entity]
class Coupon
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private(set) ?int $id = null;

    public function __construct(
        #[ORM\Column]
        private(set) string $code,
        #[ORM\Column(type: 'smallint')]
        private(set) int $discount,
    ) {
        Assert::alnum($code);
        Assert::range($discount, 1, 100);
    }
}
