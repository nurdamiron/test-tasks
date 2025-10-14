<?php

namespace App\Service;

use App\DTO\LoginDTO;
use App\DTO\RegisterDTO;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private JWTTokenManagerInterface $jwtManager
    ) {
    }

    /**
     * Register new user
     */
    public function register(RegisterDTO $dto): User
    {
        $existingUser = $this->userRepository->findByEmail($dto->email);
        if ($existingUser) {
            throw new \Exception('User with this email already exists');
        }

        $user = new User();
        $user->setEmail($dto->email);
        $user->setUsername($dto->username);

        $hashedPassword = $this->passwordHasher->hashPassword($user, $dto->password);
        $user->setPassword($hashedPassword);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    /**
     * Login user and generate JWT token
     */
    public function login(LoginDTO $dto): ?array
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (!$user || !$this->passwordHasher->isPasswordValid($user, $dto->password)) {
            return null;
        }

        $token = $this->jwtManager->create($user);

        return [
            'token' => $token,
            'user' => $user->toArray()
        ];
    }
}