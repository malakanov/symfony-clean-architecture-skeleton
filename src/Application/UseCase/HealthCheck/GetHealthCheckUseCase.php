<?php

declare(strict_types=1);

namespace App\Application\UseCase\HealthCheck;

use App\Domain\EventDispatcherInterface;
use App\Domain\HealthCheck\DTO\SystemStatusDto;
use App\Domain\HealthCheck\Enum\HealthStatusEnum;
use App\Domain\HealthCheck\Event\HealthCheckedEvent;
use App\Domain\HealthCheck\Repository\HealthCheckRepositoryInterface;

readonly class GetHealthCheckUseCase
{
    public function __construct(
        private HealthCheckRepositoryInterface $healthCheckRepository,
        private EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function execute(): SystemStatusDto
    {
        $isDbWorking = $this->healthCheckRepository->isDatabaseConnectionWorking();
        $isRabbitWorking = $this->healthCheckRepository->isRabbitMQConnectionWorking();

        // Determine health status based on service states
        $healthStatusEnum = $this->determineHealthStatus($isDbWorking, $isRabbitWorking);

        $details = [
            'database' => $isDbWorking ? 'up' : 'down',
            'rabbitmq' => $isRabbitWorking ? 'up' : 'down',
        ];

        // Add failure details for better diagnostics
        if (!$isDbWorking) {
            $details['database_error'] = 'Database connection failed';
        }

        if (!$isRabbitWorking) {
            $details['rabbitmq_error'] = 'RabbitMQ connection failed';
        }

        $message = $this->generateStatusMessage($healthStatusEnum, $isDbWorking, $isRabbitWorking);

        $systemStatusDto = new SystemStatusDto(
            healthStatusEnum: $healthStatusEnum,
            checkedAt: new \DateTimeImmutable(),
            details: $details,
            message: $message,
        );

        $this->eventDispatcher->dispatch(new HealthCheckedEvent($systemStatusDto));

        return $systemStatusDto;
    }

    private function determineHealthStatus(bool $isDbWorking, bool $isRabbitWorking): HealthStatusEnum
    {
        if ($isDbWorking && $isRabbitWorking) {
            return HealthStatusEnum::HEALTHY;
        }

        if ($isDbWorking || $isRabbitWorking) {
            return HealthStatusEnum::DEGRADED;
        }

        return HealthStatusEnum::UNHEALTHY;
    }

    private function generateStatusMessage(HealthStatusEnum $healthStatusEnum, bool $isDbWorking, bool $isRabbitWorking): string
    {
        return match ($healthStatusEnum) {
            HealthStatusEnum::HEALTHY => 'All systems are operational',
            HealthStatusEnum::DEGRADED => $this->buildDegradedMessage($isDbWorking, $isRabbitWorking),
            HealthStatusEnum::UNHEALTHY => 'Critical services are unavailable',
        };
    }

    private function buildDegradedMessage(bool $isDbWorking, bool $isRabbitWorking): string
    {
        $failedServices = [];

        if (!$isDbWorking) {
            $failedServices[] = 'database';
        }

        if (!$isRabbitWorking) {
            $failedServices[] = 'rabbitmq';
        }

        return \sprintf(
            'Service%s %s not responding',
            \count($failedServices) > 1 ? 's' : '',
            implode(' and ', $failedServices)
        );
    }
}
