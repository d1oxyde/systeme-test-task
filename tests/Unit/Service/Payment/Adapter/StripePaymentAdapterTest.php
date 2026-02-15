<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Payment\Adapter;

use App\Service\Payment\Adapter\StripePaymentAdapter;
use App\Service\Payment\Exception\PaymentFailedException;
use Money\Currencies\ISOCurrencies;
use Money\Currency;
use Money\Formatter\DecimalMoneyFormatter;
use Money\Money;
use PHPUnit\Framework\TestCase;
use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

class StripePaymentAdapterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->formatter = new DecimalMoneyFormatter(new ISOCurrencies());
    }

    public function testGetTypeReturnsStripe(): void
    {
        $processor = $this->createMock(StripePaymentProcessor::class);

        $adapter = new StripePaymentAdapter($processor, $this->formatter);

        $this->assertSame('stripe', $adapter->getType());
    }

    public function testPaySuccessDoesNotThrow(): void
    {
        $processor = $this->createMock(StripePaymentProcessor::class);

        $money = Money::EUR(1050);

        $processor->expects(self::once())
            ->method('processPayment')
            ->with(10.50)
            ->willReturn(true);

        $adapter = new StripePaymentAdapter($processor, $this->formatter);

        $adapter->pay($money);

        $this->addToAssertionCount(1);
    }

    public function testPayFailureThrowsPaymentFailedException(): void
    {
        $processor = $this->createMock(StripePaymentProcessor::class);

        $money = Money::EUR(999);

        $processor->expects($this->once())
            ->method('processPayment')
            ->with(9.99)
            ->willReturn(false);

        $adapter = new StripePaymentAdapter($processor, $this->formatter);

        $this->expectException(PaymentFailedException::class);
        $this->expectExceptionMessage('Stripe payment failed');

        $adapter->pay($money);
    }
}
