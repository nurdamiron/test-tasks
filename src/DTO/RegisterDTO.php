<?php

namespace App\DTO;

use App\Validator\StrongPassword;
use App\Validator\UniqueEmail;
use Symfony\Component\Validator\Constraints as Assert;

class RegisterDTO
{
    #[Assert\NotBlank(message: 'Email cannot be blank')]
    #[Assert\Email(message: 'Email must be valid')]
    #[UniqueEmail]
    public string $email;

    #[Assert\NotBlank(message: 'Username cannot be blank')]
    #[Assert\Length(
        min: 3,
        max: 50,
        minMessage: 'Username must be at least {{ limit }} characters long',
        maxMessage: 'Username cannot be longer than {{ limit }} characters'
    )]
    #[Assert\Regex(
        pattern: '/^[a-zA-Z0-9_-]+$/',
        message: 'Username can only contain letters, numbers, underscores and hyphens'
    )]
    public string $username;

    #[Assert\NotBlank(message: 'Password cannot be blank')]
    #[StrongPassword(minLength: 8)]
    public string $password;
}