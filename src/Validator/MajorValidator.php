<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class MajorValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        /* @var Major $constraint */

        if (null === $value || '' === $value) {
            return;
        }

        if (!$value instanceof \DateTimeInterface) {
            return;
        }

        $now = new \DateTime();
        $age = $now->diff($value)->y;
        if ($age < 18) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ age }}', (string) $age)
                ->addViolation();
        }
    }
}
