<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller\CalculatePrice;

use App\Tests\Functional\Controller\AbstractEndpointCest;
use App\Tests\Support\FunctionalTester;
use Money\Money;

class CalculatePriceControllerCest extends AbstractEndpointCest
{
    protected function getEndpoint(): string
    {
        return 'POST /calculate-price';
    }

    public function testFailWhenProductNotFound(FunctionalTester $I): void
    {
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => 0,
            'taxNumber' => $taxNumber,
        ]);

        $I->seeResponseCodeIs(404);
        $I->assertJsonErrorResponse('PRODUCT_NOT_FOUND', 'Product not found');
    }

    public function testFailWhenCouponNotFound(FunctionalTester $I): void
    {
        $product = $I->haveProduct('iPhone', Money::EUR(10000));
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => $product->id,
            'taxNumber' => $taxNumber,
            'couponCode' => 'UNKNOWN',
        ]);

        $I->seeResponseCodeIs(404);
        $I->assertJsonErrorResponse('COUPON_NOT_FOUND', 'Coupon not found');
    }

    public function testCanCalculatePriceWithCoupon(FunctionalTester $I): void
    {
        $product = $I->haveProduct('iPhone', Money::EUR(10000));
        $coupon = $I->haveCoupon('SAVE10', 10);
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => $product->id,
            'taxNumber' => $taxNumber,
            'couponCode' => $coupon->code,
        ]);

        $I->seeResponseCodeIs(200);
        $I->assertJsonSuccessResponse([
            'amount' => '10800',
            'currency' => 'EUR',
        ]);
    }

    public function testCanCalculatePriceWithoutCoupon(FunctionalTester $I): void
    {
        $product = $I->haveProduct('iPhone', Money::EUR(10000));
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => $product->id,
            'taxNumber' => $taxNumber,
            'couponCode' => null,
        ]);

        $I->seeResponseCodeIs(200);
        $I->assertJsonSuccessResponse([
            'amount' => '12000',
            'currency' => 'EUR',
        ]);
    }
}
