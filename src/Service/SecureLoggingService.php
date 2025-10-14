<?php

namespace App\Service;

use Psr\Log\LoggerInterface;

class SecureLoggingService
{
    private const SENSITIVE_FIELDS = [
        'password',
        'token',
        'secret',
        'key',
        'auth',
        'credential',
        'jwt',
        'access_token',
        'refresh_token',
        'api_key',
        'private_key',
        'session_id',
        'cookie',
        'ssn',
        'credit_card',
        'bank_account',
        'pin',
        'otp',
        'verification_code'
    ];

    private const SENSITIVE_PATTERNS = [
        '/password["\']?\s*[:=]\s*["\']?[^"\']+["\']?/i',
        '/token["\']?\s*[:=]\s*["\']?[^"\']+["\']?/i',
        '/secret["\']?\s*[:=]\s*["\']?[^"\']+["\']?/i',
        '/key["\']?\s*[:=]\s*["\']?[^"\']+["\']?/i',
        '/Bearer\s+[A-Za-z0-9\-._~+\/]+=*/i',
        '/[A-Za-z0-9\-._~+\/]+=*\.(?:[A-Za-z0-9\-._~+\/]+=*){2}/',
    ];

    public function __construct(
        private LoggerInterface $logger
    ) {
    }

    /**
     * Log info securely filtering sensitive data
     */
    public function logInfo(string $message, array $context = []): void
    {
        $this->logger->info($message, $this->sanitizeContext($context));
    }

    public function logError(string $message, array $context = []): void
    {
        $this->logger->error($message, $this->sanitizeContext($context));
    }

    public function logWarning(string $message, array $context = []): void
    {
        $this->logger->warning($message, $this->sanitizeContext($context));
    }

    public function logDebug(string $message, array $context = []): void
    {
        $this->logger->debug($message, $this->sanitizeContext($context));
    }

    public function logSecurityEvent(string $event, array $context = []): void
    {
        $sanitizedContext = $this->sanitizeContext($context);
        $sanitizedContext['security_event'] = true;
        $sanitizedContext['timestamp'] = date('Y-m-d H:i:s');

        $this->logger->warning("SECURITY EVENT: {$event}", $sanitizedContext);
    }

    public function logAuthentication(string $action, array $context = []): void
    {
        $sanitizedContext = $this->sanitizeContext($context);
        $sanitizedContext['auth_action'] = $action;

        $this->logger->info("AUTH: {$action}", $sanitizedContext);
    }

    private function sanitizeContext(array $context): array
    {
        $sanitized = [];

        foreach ($context as $key => $value) {
            $lowerKey = strtolower($key);

            if ($this->isSensitiveField($lowerKey)) {
                $sanitized[$key] = '[REDACTED]';
                continue;
            }

            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeContext($value);
                continue;
            }

            if (is_string($value)) {
                $sanitized[$key] = $this->sanitizeString($value);
                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }

    private function isSensitiveField(string $fieldName): bool
    {
        foreach (self::SENSITIVE_FIELDS as $sensitiveField) {
            if (str_contains($fieldName, $sensitiveField)) {
                return true;
            }
        }
        return false;
    }

    private function sanitizeString(string $value): string
    {
        if (strlen($value) > 1000) {
            $value = substr($value, 0, 1000) . '...';
        }

        foreach (self::SENSITIVE_PATTERNS as $pattern) {
            $value = preg_replace($pattern, '[REDACTED]', $value);
        }

        return $value;
    }
}