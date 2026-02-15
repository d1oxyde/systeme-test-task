<?php

declare(strict_types=1);

namespace App\Service\Payment;

use App\Service\Payment\Exception\PaymentFailedException;
use Money\Money;

interface PaymentProcessorInterface
{
    public function getType(): string;

    /**
     * @throws PaymentFailedException
     */
    public function pay(Money $money): void;
}
