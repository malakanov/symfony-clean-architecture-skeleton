<?php

declare(strict_types=1);

namespace App\Infrastructure\EventHandler\HealthCheck;

use App\Application\EventListener\HealthCheckedEventListener;
use App\Domain\HealthCheck\Event\HealthCheckedEvent;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
readonly class HealthCheckEventHandler
{
    public function __construct(
        private HealthCheckedEventListener $healthCheckedEventListener,
    ) {
    }

    public function __invoke(HealthCheckedEvent $healthCheckedEvent): void
    {
        $this->healthCheckedEventListener->listen($healthCheckedEvent);
    }
}
