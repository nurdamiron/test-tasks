<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

/**
 * Validator for checking task status validity
 */
#[\Attribute]
class ValidTaskStatus extends Constraint
{
    public string $message = 'Status must be one of: {{ valid_statuses }}';
    
    public array $validStatuses = ['pending', 'in_progress', 'completed'];
    
    public function __construct(
        array $options = [],
        ?array $groups = null,
        mixed $payload = null,
        ?array $validStatuses = null
    ) {
        parent::__construct($options, $groups, $payload);
        $this->validStatuses = $validStatuses ?? $this->validStatuses;
    }
}