<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class ValidTaskStatusValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ValidTaskStatus) {
            throw new UnexpectedTypeException($constraint, ValidTaskStatus::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        if (!in_array($value, $constraint->validStatuses, true)) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ valid_statuses }}', implode(', ', $constraint->validStatuses))
                ->addViolation();
        }
    }
}