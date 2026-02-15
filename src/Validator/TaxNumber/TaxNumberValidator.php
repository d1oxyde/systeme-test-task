<?php

declare(strict_types=1);

namespace App\Validator\TaxNumber;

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
            new TaxNumber($value);
        } catch (InvalidArgumentException) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
