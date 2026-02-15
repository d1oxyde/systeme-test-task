<?php

declare(strict_types=1);

namespace App\Service\Payment;

use App\Service\Payment\Exception\PaymentFailedException;
use Money\Money;

readonly class PaymentService
{
    public function __construct(
        private PaymentProcessorRegistry $paymentProcessorRegistry,
    ) {
    }

    /**
     * @throws PaymentFailedException
     */
    public function pay(string $paymentType, Money $money): void
    {
        $processor = $this->paymentProcessorRegistry->get($paymentType);
        $processor->pay($money);
    }
}
