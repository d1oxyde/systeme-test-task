<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Payment\Adapter;

use App\Service\Payment\Adapter\PaypalPaymentAdapter;
use App\Service\Payment\Exception\PaymentFailedException;
use Exception;
use Money\Money;
use PHPUnit\Framework\TestCase;
use Systemeio\TestForCandidates\PaymentProcessor\PaypalPaymentProcessor;

class PaypalPaymentAdapterTest extends TestCase
{
    public function testGetTypeReturnsPaypal(): void
    {
        $processor = $this->createMock(PaypalPaymentProcessor::class);

        $adapter = new PaypalPaymentAdapter($processor);

        $this->assertSame('paypal', $adapter->getType());
    }

    public function testPaySuccessDoesNotThrow(): void
    {
        $processor = $this->createMock(PaypalPaymentProcessor::class);

        $money = Money::EUR(1050);

        $processor->expects(self::once())
            ->method('pay')
            ->with(1050);

        $adapter = new PaypalPaymentAdapter($processor);

        $adapter->pay($money);

        $this->addToAssertionCount(1);
    }

    public function testPayFailureThrowsPaymentFailedException(): void
    {
        $processor = $this->createMock(PaypalPaymentProcessor::class);

        $money = Money::EUR(999);

        $processor->expects(self::once())
            ->method('pay')
            ->with(999)
            ->willThrowException(new Exception('processor failed'));

        $adapter = new PaypalPaymentAdapter($processor);

        $this->expectException(PaymentFailedException::class);
        $this->expectExceptionMessage('PayPal payment failed');

        $adapter->pay($money);
    }
}
