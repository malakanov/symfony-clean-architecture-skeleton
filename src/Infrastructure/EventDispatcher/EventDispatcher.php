<?php

declare(strict_types=1);

namespace App\Infrastructure\EventDispatcher;

use App\Domain\EventDispatcherInterface;
use Symfony\Component\Messenger\MessageBusInterface;

readonly class EventDispatcher implements EventDispatcherInterface
{
    public function __construct(private MessageBusInterface $messageBus)
    {
    }

    #[\Override]
    public function dispatch(object $event): void
    {
        $this->messageBus->dispatch($event);
    }
}
