<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class LoginDTO
{
    #[Assert\NotBlank(message: 'Email cannot be blank')]
    #[Assert\Email(message: 'Email must be valid')]
    public string $email;

    #[Assert\NotBlank(message: 'Password cannot be blank')]
    public string $password;
}