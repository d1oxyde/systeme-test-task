<?php

declare(strict_types=1);

namespace App\Validator\TaxNumber;

use App\Service\Price\TaxNumber as PriceTaxNumber;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Webmozart\Assert\InvalidArgumentException;

class TaxNumberValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof TaxNumber) {
            return;
        }

        if (!is_string($value) || empty($value)) {
            return;
        }

        try {
            new PriceTaxNumber($value);
        } catch (InvalidArgumentException) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
