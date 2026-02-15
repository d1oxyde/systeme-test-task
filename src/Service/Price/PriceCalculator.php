<?php

declare(strict_types=1);

namespace App\Service\Price;

use App\Entity\Coupon;
use App\Entity\Product;
use Money\Money;

readonly class PriceCalculator
{
    public function __construct(private TaxRateProvider $taxRateProvider)
    {
    }

    public function calculate(
        Product $product,
        TaxNumber $taxNumber,
        ?Coupon $coupon = null,
    ): Money {
        $price = $product->price;

        if (null !== $coupon) {
            $price = $this->applyCoupon($price, $coupon);
        }

        return $this->applyTax($price, $taxNumber);
    }

    private function applyCoupon(Money $price, Coupon $coupon): Money
    {
        $discount = $price->multiply($coupon->discount)->divide(100);

        return $price->subtract($discount);
    }

    private function applyTax(Money $price, TaxNumber $taxNumber): Money
    {
        $rate = $this->taxRateProvider->forCountry($taxNumber->country());
        $tax = $price->multiply($rate)->divide(100);

        return $price->add($tax);
    }
}
