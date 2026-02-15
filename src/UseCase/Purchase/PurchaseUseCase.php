<?php

declare(strict_types=1);

namespace App\UseCase\Purchase;

use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Service\Payment\Exception\PaymentFailedException;
use App\Service\Price\TaxNumber;
use App\Service\Purchase\PurchaseService;
use App\UseCase\Purchase\Exception\CouponNotFoundException;
use App\UseCase\Purchase\Exception\ProductNotFoundException;

readonly class PurchaseUseCase
{
    public function __construct(
        private ProductRepository $productRepository,
        private CouponRepository $couponRepository,
        private PurchaseService $purchaseService,
    ) {
    }

    /**
     * @throws CouponNotFoundException
     * @throws PaymentFailedException
     * @throws ProductNotFoundException
     */
    public function handle(
        int $productId,
        string $taxNumber,
        string $paymentType,
        ?string $couponCode,
    ): void {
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

        $this->purchaseService->purchase(
            product: $product,
            taxNumber: new TaxNumber($taxNumber),
            paymentType: $paymentType,
            coupon: $coupon,
        );
    }
}
