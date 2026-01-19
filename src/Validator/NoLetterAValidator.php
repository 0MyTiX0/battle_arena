<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class NoLetterAValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        /* @var NoLetterA $constraint */

        if (null === $value || '' === $value) {
            return;
        }

        // Vérifie si la chaîne contient la lettre 'a' ou 'A'
        if (stripos($value, 'a') !== false) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $value)
                ->addViolation(); 
        }
    }
}
