<?php

declare(strict_types=1);

namespace App\UseCase\CalculatePrice;

use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Service\Price\PriceCalculator;
use App\Service\Price\TaxNumber;
use App\UseCase\CalculatePrice\Exception\CouponNotFoundException;
use App\UseCase\CalculatePrice\Exception\ProductNotFoundException;
use Money\Money;

readonly class CalculatePriceUseCase
{
    public function __construct(
        private ProductRepository $productRepository,
        private CouponRepository $couponRepository,
        private PriceCalculator $priceCalculator,
    ) {
    }

    /**
     * @throws CouponNotFoundException
     * @throws ProductNotFoundException
     */
    public function handle(
        int $productId,
        string $taxNumber,
        ?string $couponCode,
    ): Money {
        $product = $this->productRepository->findById($productId);
        if (null === $product) {
            throw new ProductNotFoundException();
        }

        $coupon = null;
        if (null !== $couponCode) {
            $coupon = $this->couponRepository->findByCode($couponCode);
            if (null === $coupon) {
                throw new CouponNotFoundException();
            }
        }

        return $this->priceCalculator->calculate(
            product: $product,
            taxNumber: new TaxNumber($taxNumber),
            coupon: $coupon,
        );
    }
}
