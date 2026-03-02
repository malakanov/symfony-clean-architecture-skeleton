<?php

declare(strict_types=1);

namespace App\Domain\HealthCheck\Repository;

interface HealthCheckRepositoryInterface
{
    public function isDatabaseConnectionWorking(): bool;

    public function isRabbitMQConnectionWorking(): bool;
}
