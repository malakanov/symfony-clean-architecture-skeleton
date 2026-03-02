<?php

declare(strict_types=1);

namespace App\Domain\HealthCheck\Enum;

enum HealthStatusEnum: string
{
    case HEALTHY = 'healthy';
    case DEGRADED = 'degraded';
    case UNHEALTHY = 'unhealthy';

    public function getDescription(): string
    {
        return match ($this) {
            self::HEALTHY => 'All systems operational',
            self::DEGRADED => 'Some services are experiencing issues',
            self::UNHEALTHY => 'Critical services are down',
        };
    }

    public function getHttpStatusCode(): int
    {
        return match ($this) {
            self::HEALTHY => 200,
            self::DEGRADED => 200, // Still responding but with warnings
            self::UNHEALTHY => 503, // Service unavailable
        };
    }
}
