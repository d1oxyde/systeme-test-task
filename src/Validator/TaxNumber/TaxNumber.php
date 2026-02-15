<?php

declare(strict_types=1);

namespace App\Validator\TaxNumber;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute]
class TaxNumber extends Constraint
{
    public string $message = 'Invalid tax number format.';

    public function getDefaultOption(): ?string
    {
        return 'message';
    }
}
