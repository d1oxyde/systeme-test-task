<?php

declare(strict_types=1);

namespace App\Controller\Purchase;

use App\Validator\PaymentType\PaymentType;
use App\Validator\TaxNumber\TaxNumber;
use Symfony\Component\Validator\Constraints as Assert;

readonly class PurchaseRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\PositiveOrZero]
        public int $productId,
        #[Assert\NotBlank]
        #[TaxNumber]
        public string $taxNumber,
        #[Assert\NotBlank]
        #[PaymentType]
        public string $paymentProcessor,
        public ?string $couponCode = null,
    ) {
    }
}
