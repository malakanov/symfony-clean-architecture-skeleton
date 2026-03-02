<?php

declare(strict_types=1);

namespace App\Tests\Domain\HealthCheck\DTO;

use App\Domain\HealthCheck\DTO\SystemStatusDto;
use App\Domain\HealthCheck\Enum\HealthStatusEnum;
use PHPUnit\Framework\TestCase;

final class SystemStatusDtoTest extends TestCase
{
    public function testJsonSerializeWithDefaultMessage(): void
    {
        $details = ['database' => 'up', 'rabbitmq' => 'down'];

        $systemStatusDto = new SystemStatusDto(
            healthStatusEnum: HealthStatusEnum::DEGRADED,
            checkedAt: new \DateTimeImmutable('2025-01-01T00:00:00+00:00'),
            details: $details,
        );

        $data = $systemStatusDto->jsonSerialize();

        $this->assertSame(expected: 'degraded', actual: $data['status']);
        $this->assertSame(expected: 'Some services are experiencing issues', actual: $data['message']);
        $this->assertSame(expected: '2025-01-01T00:00:00+00:00', actual: $data['checked_at']);
        $this->assertSame(expected: $details, actual: $data['details']);
    }

    public function testJsonSerializeWithCustomMessage(): void
    {
        $systemStatusDto = new SystemStatusDto(
            healthStatusEnum: HealthStatusEnum::HEALTHY,
            checkedAt: new \DateTimeImmutable('2025-01-01T00:00:00+00:00'),
            details: [],
            message: 'Custom health message'
        );

        $data = $systemStatusDto->jsonSerialize();

        $this->assertSame(expected: 'healthy', actual: $data['status']);
        $this->assertSame(expected: 'Custom health message', actual: $data['message']);
    }

    public function testStatusMethods(): void
    {
        $healthy = new SystemStatusDto(HealthStatusEnum::HEALTHY, new \DateTimeImmutable());
        $degraded = new SystemStatusDto(HealthStatusEnum::DEGRADED, new \DateTimeImmutable());
        $unhealthy = new SystemStatusDto(HealthStatusEnum::UNHEALTHY, new \DateTimeImmutable());

        $this->assertTrue($healthy->isHealthy());
        $this->assertFalse($healthy->isDegraded());
        $this->assertFalse($healthy->isUnhealthy());

        $this->assertFalse($degraded->isHealthy());
        $this->assertTrue($degraded->isDegraded());
        $this->assertFalse($degraded->isUnhealthy());

        $this->assertFalse($unhealthy->isHealthy());
        $this->assertFalse($unhealthy->isDegraded());
        $this->assertTrue($unhealthy->isUnhealthy());

        $this->assertSame(200, $healthy->getHttpStatusCode());
        $this->assertSame(200, $degraded->getHttpStatusCode());
        $this->assertSame(503, $unhealthy->getHttpStatusCode());
    }
}
