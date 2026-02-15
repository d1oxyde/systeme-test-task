<?php

declare(strict_types=1);

namespace App\Validator\PaymentType;

use App\Service\Payment\PaymentTypeSupportsInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class PaymentTypeValidator extends ConstraintValidator
{
    public function __construct(
        private readonly PaymentTypeSupportsInterface $paymentTypeSupports,
    ) {
    }

    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof PaymentType) {
            return;
        }

        if (!is_string($value) || empty($value)) {
            return;
        }

        if (!$this->paymentTypeSupports->supports($value)) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
