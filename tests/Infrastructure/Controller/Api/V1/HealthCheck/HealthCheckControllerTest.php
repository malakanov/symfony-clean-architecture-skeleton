<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Controller\Api\V1\HealthCheck;

use App\Domain\ApiToken\Repository\ApiTokenRepositoryInterface;
use App\Domain\HealthCheck\Repository\HealthCheckRepositoryInterface;
use App\Infrastructure\Entity\ApiTokenOrmEntity;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;

final class HealthCheckControllerTest extends WebTestCase
{
    public function testHealthEndpointReturnsOkData(): void
    {
        $this->setUpDependencies();

        $client = self::getClient();

        $client->request(
            method: 'GET',
            uri: '/api/v1/health',
            server: [
                'HTTP_AUTHORIZATION' => 'Bearer test-token',
            ],
        );

        $response = $client->getResponse();
        $this->assertSame(expected: 200, actual: $response->getStatusCode());
        $json = json_decode($response->getContent(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($json);
        $this->assertArrayHasKey(key: 'data', array: $json);
        $this->assertSame(expected: 'healthy', actual: $json['data']['status']);
        $this->assertSame(expected: ['database' => 'up', 'rabbitmq' => 'up'], actual: $json['data']['details']);
        $this->assertArrayHasKey(key: 'checked_at', array: $json['data']);
    }

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        self::createClient();
    }

    private function setUpDependencies(): void
    {
        $healthCheckRepository = $this->createStub(HealthCheckRepositoryInterface::class);
        $healthCheckRepository->method('isDatabaseConnectionWorking')->willReturn(true);
        $healthCheckRepository->method('isRabbitMQConnectionWorking')->willReturn(true);

        self::getContainer()->set(HealthCheckRepositoryInterface::class, $healthCheckRepository);

        $apiTokenRepository = $this->createStub(ApiTokenRepositoryInterface::class);
        $apiTokenRepository->method('findValidToken')
            ->willReturnCallback(function (string $token): ?ApiTokenOrmEntity {
                if ('test-token' !== $token) {
                    return null;
                }

                return new ApiTokenOrmEntity(
                    token: 'test-token',
                    identifier: 'test-user',
                    roles: ['ROLE_API'],
                );
            });

        self::getContainer()->set(ApiTokenRepositoryInterface::class, $apiTokenRepository);

        $messageBus = $this->createStub(MessageBusInterface::class);
        $messageBus->method('dispatch')->willReturnCallback(fn ($message): Envelope => new Envelope($message));

        self::getContainer()->set(MessageBusInterface::class, $messageBus);
    }
}
