<?php

namespace App\Service;

use App\Exception\TaskNotFoundException;
use App\Exception\ValidationException;
use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\DBAL\Exception\DriverException;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class ErrorHandlerService
{
    public function __construct(
        private LoggerInterface $logger
    ) {
    }

    /**
     * Handle exceptions and return appropriate HTTP response
     */
    public function handleException(\Throwable $exception, ?string $context = null): JsonResponse
    {
        $this->logException($exception, $context);

        return match (true) {
            $exception instanceof ValidationException => $this->handleValidationException($exception),
            $exception instanceof TaskNotFoundException => $this->handleTaskNotFoundException($exception),
            $exception instanceof ConnectionException => $this->handleDatabaseConnectionException($exception),
            $exception instanceof DriverException => $this->handleDatabaseDriverException($exception),
            $exception instanceof UniqueConstraintViolationException => $this->handleUniqueConstraintViolation($exception),
            $exception instanceof ForeignKeyConstraintViolationException => $this->handleForeignKeyConstraintViolation($exception),
            default => $this->handleGenericException($exception)
        };
    }

    private function handleValidationException(ValidationException $exception): JsonResponse
    {
        $errors = [];
        foreach ($exception->getViolations() as $violation) {
            $errors[] = [
                'field' => $violation->getPropertyPath(),
                'message' => $violation->getMessage(),
                'invalidValue' => $violation->getInvalidValue()
            ];
        }

        return new JsonResponse([
            'success' => false,
            'error' => 'Validation failed',
            'violations' => $errors
        ], Response::HTTP_BAD_REQUEST);
    }

    private function handleTaskNotFoundException(TaskNotFoundException $exception): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'error' => $exception->getMessage()
        ], Response::HTTP_NOT_FOUND);
    }

    private function handleDatabaseConnectionException(ConnectionException $exception): JsonResponse
    {
        $this->logger->error('Database connection failed', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        return new JsonResponse([
            'success' => false,
            'error' => 'Database connection failed'
        ], Response::HTTP_SERVICE_UNAVAILABLE);
    }

    private function handleDatabaseDriverException(DriverException $exception): JsonResponse
    {
        $this->logger->error('Database driver error', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        return new JsonResponse([
            'success' => false,
            'error' => 'Database operation failed'
        ], Response::HTTP_SERVICE_UNAVAILABLE);
    }

    private function handleUniqueConstraintViolation(UniqueConstraintViolationException $exception): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'error' => 'Resource already exists'
        ], Response::HTTP_CONFLICT);
    }

    private function handleForeignKeyConstraintViolation(ForeignKeyConstraintViolationException $exception): JsonResponse
    {
        return new JsonResponse([
            'success' => false,
            'error' => 'Referenced resource not found'
        ], Response::HTTP_BAD_REQUEST);
    }

    private function handleGenericException(\Throwable $exception): JsonResponse
    {
        $this->logger->error('Unhandled exception', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        return new JsonResponse([
            'success' => false,
            'error' => 'Internal server error'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    private function logException(\Throwable $exception, ?string $context = null): void
    {
        $logData = [
            'error' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString()
        ];

        if ($context) {
            $logData['context'] = $context;
        }

        $this->logger->error('Exception occurred', $logData);
    }
}