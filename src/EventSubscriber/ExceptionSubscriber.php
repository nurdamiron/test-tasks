<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\KernelEvents;
use Psr\Log\LoggerInterface;

class ExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface $logger
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        $request = $event->getRequest();

        // Only handle API requests (requests expecting JSON)
        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        // Log the exception
        $this->logger->error('API Exception', [
            'exception' => get_class($exception),
            'message' => $exception->getMessage(),
            'path' => $request->getPathInfo(),
            'method' => $request->getMethod(),
        ]);

        // Handle 404 exceptions
        if ($exception instanceof NotFoundHttpException) {
            $response = new JsonResponse([
                'success' => false,
                'error' => 'Resource not found'
            ], Response::HTTP_NOT_FOUND);

            $event->setResponse($response);
            return;
        }

        // Handle other exceptions with generic 500 error
        $response = new JsonResponse([
            'success' => false,
            'error' => 'Internal server error'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);

        $event->setResponse($response);
    }
}
