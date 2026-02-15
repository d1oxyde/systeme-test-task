<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller\Purchase;

use App\Tests\Functional\Controller\AbstractEndpointCest;
use App\Tests\Support\FunctionalTester;
use Money\Money;

class PurchaseControllerCest extends AbstractEndpointCest
{
    protected function getEndpoint(): string
    {
        return 'POST /purchase';
    }

    public function testFailWhenProductNotFound(FunctionalTester $I): void
    {
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => 0,
            'taxNumber' => $taxNumber,
            'paymentProcessor' => 'paypal',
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
            'paymentProcessor' => 'paypal',
        ]);

        $I->seeResponseCodeIs(404);
        $I->assertJsonErrorResponse('COUPON_NOT_FOUND', 'Coupon not found');
    }

    public function testFailWhenPaymentFailed(FunctionalTester $I): void
    {
        $product = $I->haveProduct('iPhone', Money::EUR(1000));
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => $product->id,
            'taxNumber' => $taxNumber,
            'paymentProcessor' => 'stripe',
        ]);

        $I->seeResponseCodeIs(409);
        $I->assertJsonErrorResponse('PAYMENT_FAILED', 'Stripe payment failed');
    }

    public function testCanPurchaseWithCoupon(FunctionalTester $I): void
    {
        $product = $I->haveProduct('iPhone', Money::EUR(10000));
        $coupon = $I->haveCoupon('SAVE10', 10);
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => $product->id,
            'taxNumber' => $taxNumber,
            'couponCode' => $coupon->code,
            'paymentProcessor' => 'paypal',
        ]);

        $I->seeResponseCodeIs(200);
        $I->assertJsonSuccessResponse([]);
    }

    public function testCanPurchaseWithoutCoupon(FunctionalTester $I): void
    {
        $product = $I->haveProduct('iPhone', Money::EUR(10000));
        $taxNumber = 'FRBB123456789';

        $this->sendRequest(body: [
            'productId' => $product->id,
            'taxNumber' => $taxNumber,
            'couponCode' => null,
            'paymentProcessor' => 'paypal',
        ]);

        $I->seeResponseCodeIs(200);
        $I->assertJsonSuccessResponse([]);
    }
}
