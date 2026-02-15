<?php

declare(strict_types=1);

namespace App\Service\Purchase;

use App\Entity\Coupon;
use App\Entity\Product;
use App\Service\Payment\Exception\PaymentFailedException;
use App\Service\Payment\PaymentService;
use App\Service\Price\PriceCalculator;
use App\Service\Price\TaxNumber;

readonly class PurchaseService
{
    public function __construct(
        private PaymentService $paymentService,
        private PriceCalculator $priceCalculator,
    ) {
    }

    /**
     * @throws PaymentFailedException
     */
    public function purchase(
        Product $product,
        TaxNumber $taxNumber,
        string $paymentType,
        ?Coupon $coupon = null,
    ): void {
        $price = $this->priceCalculator->calculate(
            product: $product,
            taxNumber: $taxNumber,
            coupon: $coupon,
        );

        $this->paymentService->pay($paymentType, $price);
    }
}
