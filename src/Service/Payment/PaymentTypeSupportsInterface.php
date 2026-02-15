<?php

declare(strict_types=1);

namespace App\Service\Payment;

interface PaymentTypeSupportsInterface
{
    public function supports(string $type): bool;
}
