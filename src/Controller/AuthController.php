<?php

namespace App\Controller;

use App\DTO\LoginDTO;
use App\DTO\RegisterDTO;
use App\Entity\User;
use App\Service\AuthService;
use App\Service\ErrorHandlerService;
use App\Service\SecureLoggingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/auth', name: 'api_auth_')]
class AuthController extends AbstractController
{
    public function __construct(
        private AuthService $authService,
        private ValidatorInterface $validator,
        private ErrorHandlerService $errorHandler,
        private SecureLoggingService $secureLogger
    ) {
    }

    /**
     * Register new user
     */
    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid JSON'
                ], Response::HTTP_BAD_REQUEST);
            }

            $dto = new RegisterDTO();
            $dto->email = trim($data['email'] ?? '');
            $dto->username = trim($data['username'] ?? '');
            $dto->password = $data['password'] ?? '';

            $violations = $this->validator->validate($dto);
            if (count($violations) > 0) {
                $errors = [];
                foreach ($violations as $violation) {
                    $errors[] = [
                        'field' => $violation->getPropertyPath(),
                        'message' => $violation->getMessage()
                    ];
                }

                return new JsonResponse([
                    'success' => false,
                    'error' => 'Validation failed',
                    'violations' => $errors
                ], Response::HTTP_BAD_REQUEST);
            }

            $user = $this->authService->register($dto);

            $this->secureLogger->logAuthentication('user_registered', [
                'user_email' => $user->getEmail(),
                'username' => $user->getUsername(),
                'ip' => $request->getClientIp()
            ]);

            return new JsonResponse([
                'success' => true,
                'message' => 'User registered successfully',
                'data' => $user->toArray()
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'user registration');
        }
    }

    /**
     * User login
     */
    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        try {
            $data = json_decode($request->getContent(), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid JSON'
                ], Response::HTTP_BAD_REQUEST);
            }

            $dto = new LoginDTO();
            $dto->email = trim($data['email'] ?? '');
            $dto->password = $data['password'] ?? '';

            $violations = $this->validator->validate($dto);
            if (count($violations) > 0) {
                $errors = [];
                foreach ($violations as $violation) {
                    $errors[] = [
                        'field' => $violation->getPropertyPath(),
                        'message' => $violation->getMessage()
                    ];
                }

                return new JsonResponse([
                    'success' => false,
                    'error' => 'Validation failed',
                    'violations' => $errors
                ], Response::HTTP_BAD_REQUEST);
            }

            $result = $this->authService->login($dto);

            if (!$result) {
                $this->secureLogger->logSecurityEvent('failed_login_attempt', [
                    'email' => $dto->email,
                    'ip' => $request->getClientIp(),
                    'user_agent' => $request->headers->get('User-Agent')
                ]);

                return new JsonResponse([
                    'success' => false,
                    'error' => 'Invalid credentials'
                ], Response::HTTP_UNAUTHORIZED);
            }

            $this->secureLogger->logAuthentication('user_logged_in', [
                'user_email' => $dto->email,
                'ip' => $request->getClientIp()
            ]);

            return new JsonResponse([
                'success' => true,
                'message' => 'Login successful',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return $this->errorHandler->handleException($e, 'user login');
        }
    }

    /**
     * Get current user profile
     */
    #[Route('/profile', name: 'profile', methods: ['GET'])]
    public function profile(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return new JsonResponse([
                'success' => false,
                'error' => 'User not authenticated'
            ], Response::HTTP_UNAUTHORIZED);
        }

        return new JsonResponse([
            'success' => true,
            'data' => $user->toArray()
        ]);
    }
}