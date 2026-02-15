<?php

declare(strict_types=1);

namespace App\Tests\Unit\Entity;

use App\Entity\Coupon;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CouponTest extends TestCase
{
    #[DataProvider('invalidCodeDataProvider')]
    public function testInvalidCode(string $code): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Coupon(
            code: $code,
            discount: 1,
        );
    }

    #[DataProvider('invalidDiscountDataProvider')]
    public function testInvalidDiscount(int $discount): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Coupon(
            code: 'TRX20',
            discount: $discount,
        );
    }

    #[DataProvider('correctCouponDataProvider')]
    public function testCreate(string $code, int $discount): void
    {
        $coupon = new Coupon($code, $discount);

        $this->assertEquals($code, $coupon->code);
        $this->assertEquals($discount, $coupon->discount);
    }

    public static function invalidCodeDataProvider(): array
    {
        return [
            ['code' => ''],
            ['code' => 'A B'],
            ['code' => 'ФЕЯ'],
        ];
    }

    public static function invalidDiscountDataProvider(): array
    {
        return [
            ['discount' => 0],
            ['discount' => -1],
            ['discount' => 101],
        ];
    }

    public static function correctCouponDataProvider(): array
    {
        return [
            ['code' => 'W', 'discount' => 1],
            ['code' => 'w', 'discount' => 50],
            ['code' => '123', 'discount' => 1],
            ['code' => 'v2', 'discount' => 100],
        ];
    }
}
