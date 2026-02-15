<?php

declare(strict_types=1);

namespace App\Tests\Support\Helper;

use App\Entity\Coupon;
use Codeception\Lib\Interfaces\DependsOnModule;
use Codeception\Module;
use Codeception\Module\Doctrine;

class CouponHelper extends Module implements DependsOnModule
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

    public function haveCoupon(string $code, int $discount = 10): Coupon
    {
        $coupon = new Coupon($code, $discount);

        $this->doctrine->haveInRepository($coupon);

        return $coupon;
    }
}
