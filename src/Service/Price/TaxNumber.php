<?php

declare(strict_types=1);

namespace App\Service\Price;

use Webmozart\Assert\Assert;

use function substr;

readonly class TaxNumber
{
    private const array FORMAT_PATTERNS = [
        'DE' => '/^DE\d{9}$/',
        'IT' => '/^IT\d{11}$/',
        'GR' => '/^GR\d{9}$/',
        'FR' => '/^FR[A-Z]{2}\d{9}$/',
    ];

    private string $country;

    public function __construct(string $value)
    {
        $this->country = substr($value, 0, 2);

        Assert::keyExists(self::FORMAT_PATTERNS, $this->country, 'Unsupported country');
        Assert::regex($value, self::FORMAT_PATTERNS[$this->country], 'Invalid tax number format');
    }

    public function country(): string
    {
        return $this->country;
    }
}
