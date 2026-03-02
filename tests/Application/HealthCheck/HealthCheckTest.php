<?php

declare(strict_types=1);

namespace App\Tests\Application\HealthCheck;

use App\Application\UseCase\HealthCheck\GetHealthCheckUseCase;
use App\Domain\EventDispatcherInterface;
use App\Domain\HealthCheck\Enum\HealthStatusEnum;
use App\Domain\HealthCheck\Event\HealthCheckedEvent;
use App\Domain\HealthCheck\Repository\HealthCheckRepositoryInterface;
use PHPUnit\Framework\TestCase;

final class HealthCheckTest extends TestCase
{
    public function testExecuteOkStatusAndDispatchEvent(): void
    {
        $repo = $this->createStub(HealthCheckRepositoryInterface::class);
        $repo->method('isDatabaseConnectionWorking')->willReturn(true);
        $repo->method('isRabbitMQConnectionWorking')->willReturn(true);

        $capturedMessage = null;
        $dispatcher = $this->createMock(EventDispatcherInterface::class);
        $dispatcher->expects($this->once())
            ->method('dispatch')
            ->with(
                $this->callback(function ($message) use (&$capturedMessage): bool {
                    $capturedMessage = $message;

                    return $message instanceof HealthCheckedEvent;
                })
            );

        $getHealthCheckUseCase = new GetHealthCheckUseCase(healthCheckRepository: $repo, eventDispatcher: $dispatcher);
        $systemStatusDto = $getHealthCheckUseCase->execute();

        $this->assertEquals(expected: HealthStatusEnum::HEALTHY, actual: $systemStatusDto->healthStatusEnum);
        $this->assertTrue($systemStatusDto->isHealthy());
        $this->assertSame(expected: 200, actual: $systemStatusDto->getHttpStatusCode());
        $this->assertSame(expected: ['database' => 'up', 'rabbitmq' => 'up'], actual: $systemStatusDto->details);
        $this->assertInstanceOf(expected: HealthCheckedEvent::class, actual: $capturedMessage);
    }

    public function testExecuteErrorStatusWhenAnyDown(): void
    {
        $repo = $this->createStub(HealthCheckRepositoryInterface::class);
        $repo->method('isDatabaseConnectionWorking')->willReturn(true);
        $repo->method('isRabbitMQConnectionWorking')->willReturn(false);

        $capturedMessage = null;
        $dispatcher = $this->createMock(EventDispatcherInterface::class);
        $dispatcher->expects($this->once())
            ->method('dispatch')
            ->with(
                $this->callback(function ($message) use (&$capturedMessage): bool {
                    $capturedMessage = $message;

                    return $message instanceof HealthCheckedEvent;
                })
            );

        $getHealthCheckUseCase = new GetHealthCheckUseCase(healthCheckRepository: $repo, eventDispatcher: $dispatcher);
        $systemStatusDto = $getHealthCheckUseCase->execute();
        $this->assertEquals(expected: HealthStatusEnum::DEGRADED, actual: $systemStatusDto->healthStatusEnum);
        $this->assertTrue($systemStatusDto->isDegraded());
        $this->assertSame(expected: 200, actual: $systemStatusDto->getHttpStatusCode());
        $this->assertArrayHasKey('rabbitmq_error', $systemStatusDto->details);
        $this->assertSame(expected: [
            'database' => 'up',
            'rabbitmq' => 'down',
            'rabbitmq_error' => 'RabbitMQ connection failed',
        ], actual: $systemStatusDto->details);
    }

    public function testExecuteUnhealthyStatusWhenAllServicesDown(): void
    {
        $repo = $this->createStub(HealthCheckRepositoryInterface::class);
        $repo->method('isDatabaseConnectionWorking')->willReturn(false);
        $repo->method('isRabbitMQConnectionWorking')->willReturn(false);

        $dispatcher = $this->createMock(EventDispatcherInterface::class);
        $dispatcher->expects($this->once())->method('dispatch');

        $getHealthCheckUseCase = new GetHealthCheckUseCase(healthCheckRepository: $repo, eventDispatcher: $dispatcher);
        $systemStatusDto = $getHealthCheckUseCase->execute();

        $this->assertEquals(expected: HealthStatusEnum::UNHEALTHY, actual: $systemStatusDto->healthStatusEnum);
        $this->assertTrue($systemStatusDto->isUnhealthy());
        $this->assertSame(expected: 503, actual: $systemStatusDto->getHttpStatusCode());
        $this->assertArrayHasKey('database_error', $systemStatusDto->details);
        $this->assertArrayHasKey('rabbitmq_error', $systemStatusDto->details);
        $this->assertSame('Critical services are unavailable', $systemStatusDto->message);
    }
}
