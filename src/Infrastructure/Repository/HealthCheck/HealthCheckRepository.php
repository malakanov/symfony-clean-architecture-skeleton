<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository\HealthCheck;

use App\Domain\HealthCheck\Repository\HealthCheckRepositoryInterface;
use Doctrine\DBAL\Connection;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\Transport\Receiver\MessageCountAwareInterface;
use Symfony\Component\Messenger\Transport\TransportInterface;

readonly class HealthCheckRepository implements HealthCheckRepositoryInterface
{
    public function __construct(
        private Connection $connection,
        #[Autowire(service: 'messenger.transport.async')]
        private TransportInterface $asyncTransport,
    ) {
    }

    #[\Override]
    public function isDatabaseConnectionWorking(): bool
    {
        try {
            $this->connection->executeQuery('SELECT 1');

            return true;
        } catch (\Exception) {
            return false;
        }
    }

    #[\Override]
    public function isRabbitMQConnectionWorking(): bool
    {
        try {
            if ($this->asyncTransport instanceof MessageCountAwareInterface) {
                $this->asyncTransport->getMessageCount();

                return true;
            }

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
