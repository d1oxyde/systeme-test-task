<?php

declare(strict_types=1);

namespace App\Service\Price;

use Webmozart\Assert\Assert;

readonly class TaxRateProvider
{
    private const array RATES = [
        'DE' => 19,
        'IT' => 22,
        'FR' => 20,
        'GR' => 24,
    ];

    public function forCountry(string $country): int
    {
        Assert::keyExists(self::RATES, $country);

        return self::RATES[$country];
    }
}
