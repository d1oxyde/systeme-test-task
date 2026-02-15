<?php

declare(strict_types=1);

namespace App\Validator\PaymentType;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute]
class PaymentType extends Constraint
{
    public string $message = 'Payment type is not supported.';

    public function getDefaultOption(): ?string
    {
        return 'message';
    }
}
