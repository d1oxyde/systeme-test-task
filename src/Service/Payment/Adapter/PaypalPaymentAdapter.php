<?php

declare(strict_types=1);

namespace App\Service\Payment\Adapter;

use App\Service\Payment\Exception\PaymentFailedException;
use App\Service\Payment\PaymentProcessorInterface;
use Exception;
use Money\Money;
use Systemeio\TestForCandidates\PaymentProcessor\PaypalPaymentProcessor;

readonly class PaypalPaymentAdapter implements PaymentProcessorInterface
{
    public function __construct(private PaypalPaymentProcessor $processor)
    {
    }

    public function getType(): string
    {
        return 'paypal';
    }

    public function pay(Money $money): void
    {
        try {
            $this->processor->pay((int) $money->getAmount());
        } catch (Exception $e) {
            throw new PaymentFailedException('PayPal payment failed', 0, $e);
        }
    }
}
