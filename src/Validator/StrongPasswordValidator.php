<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class StrongPasswordValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof StrongPassword) {
            throw new UnexpectedTypeException($constraint, StrongPassword::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $password = $value;

        // Check minimum length
        if (strlen($password) < $constraint->minLength) {
            $this->context->buildViolation($constraint->minLengthMessage)
                ->setParameter('{{ limit }}', (string) $constraint->minLength)
                ->addViolation();
            return;
        }

        // Check for uppercase letters
        if ($constraint->requireUppercase && !preg_match('/[A-Z]/', $password)) {
            $this->context->buildViolation($constraint->requireUppercaseMessage)
                ->addViolation();
            return;
        }

        // Check for lowercase letters
        if ($constraint->requireLowercase && !preg_match('/[a-z]/', $password)) {
            $this->context->buildViolation($constraint->requireLowercaseMessage)
                ->addViolation();
            return;
        }

        // Check for numbers
        if ($constraint->requireNumber && !preg_match('/[0-9]/', $password)) {
            $this->context->buildViolation($constraint->requireNumberMessage)
                ->addViolation();
            return;
        }

        // Check for special characters
        if ($constraint->requireSpecialChar && !preg_match('/[^A-Za-z0-9]/', $password)) {
            $this->context->buildViolation($constraint->requireSpecialCharMessage)
                ->addViolation();
            return;
        }

        // Check for common weak passwords
        $commonPasswords = [
            'password', '123456', '123456789', 'qwerty', 'abc123',
            'password123', 'admin', 'letmein', 'welcome', 'monkey',
            '1234567890', 'password1', 'qwerty123', 'dragon', 'master'
        ];

        if (in_array(strtolower($password), $commonPasswords)) {
            $this->context->buildViolation('This password is too common and easily guessable.')
                ->addViolation();
            return;
        }

        // Check for repeating characters
        if (preg_match('/(.)\1{3,}/', $password)) {
            $this->context->buildViolation('Password cannot contain more than 3 consecutive identical characters.')
                ->addViolation();
            return;
        }
    }
}