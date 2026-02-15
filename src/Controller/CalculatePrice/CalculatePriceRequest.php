<?php

declare(strict_types=1);

namespace App\Controller\CalculatePrice;

use App\Validator\TaxNumber\TaxNumber;
use Symfony\Component\Validator\Constraints as Assert;

readonly class CalculatePriceRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\PositiveOrZero]
        public int $productId,
        #[Assert\NotBlank]
        #[TaxNumber]
        public string $taxNumber,
        public ?string $couponCode = null,
    ) {
    }
}
