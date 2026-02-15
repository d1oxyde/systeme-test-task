<?php

declare(strict_types=1);

namespace App\Doctrine\Type;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Exception\ValueNotConvertible;
use Doctrine\DBAL\Types\StringType;
use Money\Currency;
use Money\Money;

use function array_filter;
use function count;
use function explode;

class MoneyType extends StringType
{
    public const string NAME = 'money';

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?Money
    {
        if (null === $value) {
            return null;
        }

        $moneyParts = explode(' ', (string) $value, 2) |> (fn(array $parts) => array_filter($parts));

        if (2 !== count($moneyParts)) {
            return null;
        }

        [$currency, $amount] = $moneyParts;

        return new Money((int) $amount, new Currency($currency));
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (empty($value)) {
            return null;
        }

        if ($value instanceof Money) {
            return $value->getCurrency() . ' ' . $value->getAmount();
        }

        throw ValueNotConvertible::new($value, self::NAME);
    }
}
