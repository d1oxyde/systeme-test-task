<?php

declare(strict_types=1);

namespace App\Service\Payment\Adapter;

use App\Service\Payment\Exception\PaymentFailedException;
use App\Service\Payment\PaymentProcessorInterface;
use Money\Formatter\DecimalMoneyFormatter;
use Money\Money;
use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

use function var_dump;

readonly class StripePaymentAdapter implements PaymentProcessorInterface
{
    public function __construct(
        private StripePaymentProcessor $processor,
        private DecimalMoneyFormatter $decimalMoneyFormatter,
    ) {
    }

    public function getType(): string
    {
        return 'stripe';
    }

    public function pay(Money $money): void
    {
        $price = (float) $this->decimalMoneyFormatter->format($money);

        if (!$this->processor->processPayment($price)) {
            throw new PaymentFailedException('Stripe payment failed');
        }
    }
}
