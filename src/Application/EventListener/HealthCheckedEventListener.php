<?php

declare(strict_types=1);

namespace App\Application\EventListener;

use App\Domain\HealthCheck\Event\HealthCheckedEvent;
use Psr\Log\LoggerInterface;

readonly class HealthCheckedEventListener
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public function listen(HealthCheckedEvent $healthCheckedEvent): void
    {
        $this->logger->info(
            message: 'Health check executed',
            context: [
                'status' => $healthCheckedEvent->systemStatusDto->healthStatusEnum->value,
                'details' => $healthCheckedEvent->systemStatusDto->details,
            ]
        );
    }
}
