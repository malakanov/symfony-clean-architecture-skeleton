<?php

declare(strict_types=1);

namespace App\Infrastructure\EventListener;

use App\Infrastructure\Controller\Api\ErrorApiResponse;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class ExceptionListener
{
    #[AsEventListener]
    public function onExceptionEvent(ExceptionEvent $exceptionEvent): void
    {
        $request = $exceptionEvent->getRequest();

        $path = $request->getPathInfo();

        if (!str_starts_with($path, '/api')) {
            return;
        }

        $throwable = $exceptionEvent->getThrowable();

        if ($throwable instanceof HttpExceptionInterface) {
            $errorApiResponse = new ErrorApiResponse(
                error: ['message' => $throwable->getMessage()],
                status: $throwable->getStatusCode(),
            );
            $exceptionEvent->setResponse($errorApiResponse);
        }
    }
}
