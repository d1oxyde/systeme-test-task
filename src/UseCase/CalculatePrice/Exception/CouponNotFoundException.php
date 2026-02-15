<?php

declare(strict_types=1);

namespace App\UseCase\CalculatePrice\Exception;

use Exception;

class CouponNotFoundException extends Exception
{
    public function __construct()
    {
        parent::__construct('Coupon not found');
    }
}
