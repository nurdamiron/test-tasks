<?php

namespace App\DTO;

use App\Validator\ValidTaskStatus;
use Symfony\Component\Validator\Constraints as Assert;

class TaskCreateDTO
{
    #[Assert\NotBlank(message: 'Title cannot be blank')]
    #[Assert\Length(
        min: 1,
        max: 255,
        minMessage: 'Title must be at least {{ limit }} characters long',
        maxMessage: 'Title cannot be longer than {{ limit }} characters'
    )]
    #[Assert\Regex(
        pattern: '/^[^<>{}]+$/',
        message: 'Title contains invalid characters'
    )]
    public string $title;

    #[Assert\Length(
        max: 1000,
        maxMessage: 'Description cannot be longer than {{ limit }} characters'
    )]
    #[Assert\Regex(
        pattern: '/^[^<>{}]*$/',
        message: 'Description contains invalid characters'
    )]
    public ?string $description = null;

    #[Assert\NotBlank(message: 'Status cannot be blank')]
    #[ValidTaskStatus]
    public string $status = 'pending';

    /**
     * Sanitize data when creating DTO
     * Strip all HTML tags and dangerous characters
     */
    public function sanitize(): void
    {
        if ($this->title !== null) {
            // Remove all HTML tags completely
            $this->title = strip_tags($this->title);
            // Remove any remaining special characters that could be dangerous
            $this->title = preg_replace('/[<>{}]/', '', $this->title);
            $this->title = trim($this->title);
        }

        if ($this->description !== null) {
            // Remove all HTML tags completely
            $this->description = strip_tags($this->description);
            // Remove any remaining special characters that could be dangerous
            $this->description = preg_replace('/[<>{}]/', '', $this->description);
            $this->description = trim($this->description);
        }
    }
}