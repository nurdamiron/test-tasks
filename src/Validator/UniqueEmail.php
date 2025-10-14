<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * Validator for checking email uniqueness
 */
#[\Attribute]
class UniqueEmail extends Constraint
{
    public string $message = 'This email is already registered.';
    
    public function __construct(
        array $options = [],
        ?array $groups = null,
        mixed $payload = null
    ) {
        parent::__construct($options, $groups, $payload);
    }
}