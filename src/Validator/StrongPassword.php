<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * Validator for checking password strength
 */
#[\Attribute]
class StrongPassword extends Constraint
{
    public string $message = 'Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.';
    
    public int $minLength = 8;
    public string $minLengthMessage = 'Password must be at least {{ limit }} characters long.';
    
    public bool $requireUppercase = true;
    public string $requireUppercaseMessage = 'Password must contain at least one uppercase letter.';
    
    public bool $requireLowercase = true;
    public string $requireLowercaseMessage = 'Password must contain at least one lowercase letter.';
    
    public bool $requireNumber = true;
    public string $requireNumberMessage = 'Password must contain at least one number.';
    
    public bool $requireSpecialChar = true;
    public string $requireSpecialCharMessage = 'Password must contain at least one special character.';
    
    public function __construct(
        array $options = [],
        ?array $groups = null,
        mixed $payload = null,
        ?int $minLength = null,
        ?bool $requireUppercase = null,
        ?bool $requireLowercase = null,
        ?bool $requireNumber = null,
        ?bool $requireSpecialChar = null
    ) {
        parent::__construct($options, $groups, $payload);
        
        $this->minLength = $minLength ?? $this->minLength;
        $this->requireUppercase = $requireUppercase ?? $this->requireUppercase;
        $this->requireLowercase = $requireLowercase ?? $this->requireLowercase;
        $this->requireNumber = $requireNumber ?? $this->requireNumber;
        $this->requireSpecialChar = $requireSpecialChar ?? $this->requireSpecialChar;
    }
}