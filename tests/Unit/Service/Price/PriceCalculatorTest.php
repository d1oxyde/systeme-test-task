<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service\Price;

use PHPUnit\Framework\TestCase;
use App\Service\Price\PriceCalculator;
use App\Service\Price\TaxRateProvider;
use App\Service\Price\TaxNumber;
use App\Entity\Product;
use App\Entity\Coupon;
use Money\Money;

class PriceCalculatorTest extends TestCase
{
    private readonly PriceCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->calculator = new PriceCalculator(new TaxRateProvider());
    }

    public function testCalculateWithoutCouponGermany(): void
    {
        $product = new Product('Test', Money::EUR(10000));
        $taxNumber = new TaxNumber('DE123456789');

        $result = $this->calculator->calculate($product, $taxNumber);

        $this->assertEquals(Money::EUR(11900), $result);
    }

    public function testCalculateWithoutCouponItaly(): void
    {
        $product = new Product('Test', Money::EUR(10000));
        $taxNumber = new TaxNumber('IT12345678901');

        $result = $this->calculator->calculate($product, $taxNumber);

        $this->assertEquals(Money::EUR(12200), $result);
    }

    public function testCalculateWithCouponAppliedBeforeTax(): void
    {
        $product = new Product('Test', Money::EUR(10000));
        $coupon = new Coupon('SAVE10', 10);
        $taxNumber = new TaxNumber('DE123456789');

        $result = $this->calculator->calculate($product, $taxNumber, $coupon);

        $this->assertEquals(Money::EUR(10710), $result);
    }

    public function testCalculateWithHundredPercentCouponResultsInZero(): void
    {
        $product = new Product('Test', Money::EUR(10000));
        $coupon = new Coupon('FREE100', 100);
        $taxNumber = new TaxNumber('GR123456789');

        $result = $this->calculator->calculate($product, $taxNumber, $coupon);

        $this->assertEquals(Money::EUR(0), $result);
    }

    public function testUsesTaxRateProviderForCountry(): void
    {
        // Arrange
        $provider = $this->createMock(TaxRateProvider::class);
        $provider->expects($this->once())
            ->method('forCountry')
            ->with('GR')
            ->willReturn(24);

        $calculator = new PriceCalculator($provider);

        $product = new Product('iPhone', Money::EUR(10000));
        $taxNumber = new TaxNumber('GR123456789');
        $coupon = new Coupon('SALE6', 6);

        // Act
        $result = $calculator->calculate($product, $taxNumber, $coupon);

        // Assert
        $this->assertEquals(Money::EUR(11656), $result);
    }
}
