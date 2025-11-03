<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpKernel\KernelInterface;

final class ApiExceptionListener
{
    public function __construct(
        private readonly KernelInterface $kernel
    ) {
    }

    #[AsEventListener(event: KernelEvents::EXCEPTION)]
    public function onKernelException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();

        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }

        $exception = $event->getThrowable();
        echo $exception->getMessage();
        die();

        $statusCode = $exception instanceof HttpExceptionInterface
            ? $exception->getStatusCode()
            : JsonResponse::HTTP_INTERNAL_SERVER_ERROR;

        $message = 'An error occurred.';

        if ($this->kernel->getEnvironment() === 'dev') {
            $message = $exception->getMessage();
        }

        if ($this->kernel->getEnvironment() === 'dev' && $statusCode === 500) {
            $message = 'Internal Server Error';
        }

        $data = [
            'error' => [
                'code' => $statusCode,
                'message' => $message,
            ]
        ];

        $event->setResponse(new JsonResponse($data, $statusCode));
    }
}