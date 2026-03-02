<?php

declare(strict_types=1);

namespace App\Tests\Infrastructure\Repository\ApiToken;

use App\Domain\ApiToken\DTO\ApiTokenDto;
use App\Domain\ApiToken\Enum\RoleEnum;
use App\Domain\ApiToken\Repository\ApiTokenRepositoryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ApiTokenRepositoryTest extends KernelTestCase
{
    private ApiTokenRepositoryInterface $apiTokenRepository;
    private EntityManagerInterface $entityManager;

    public function testCreateToken(): void
    {
        $identifier = 'test-user';
        $roles = [RoleEnum::ROLE_ADMIN];
        $expiresAt = new \DateTimeImmutable(datetime: '+1 hour');

        $apiTokenDto = $this->apiTokenRepository->createToken(identifier: $identifier, roles: $roles, expiresAt: $expiresAt);

        $this->assertInstanceOf(expected: ApiTokenDto::class, actual: $apiTokenDto);
        $this->assertEquals(expected: $identifier, actual: $apiTokenDto->identifier);
        $this->assertEquals(expected: $roles, actual: $apiTokenDto->roles);
        $this->assertEquals(expected: $expiresAt, actual: $apiTokenDto->expiresAt);
        $this->assertTrue(condition: $apiTokenDto->active);
        $this->assertNotNull(actual: $apiTokenDto->token);
    }

    public function testFindValidToken(): void
    {
        $apiTokenDto = $this->apiTokenRepository->createToken(identifier: 'valid-user', roles: [RoleEnum::ROLE_ADMIN]);
        $tokenValue = $apiTokenDto->token;

        $this->entityManager->clear();

        $foundToken = $this->apiTokenRepository->findValidToken(token: $tokenValue);

        $this->assertNotNull(actual: $foundToken);
        $this->assertEquals(expected: 'valid-user', actual: $foundToken->identifier);
    }

    public function testFindValidTokenReturnsNullForExpiredToken(): void
    {
        $apiTokenDto = $this->apiTokenRepository->createToken(
            identifier: 'expired-user',
            roles: [RoleEnum::ROLE_ADMIN],
            expiresAt: new \DateTimeImmutable(datetime: '-1 hour')
        );

        $foundToken = $this->apiTokenRepository->findValidToken(token: $apiTokenDto->token);

        $this->assertNull(actual: $foundToken);
    }

    public function testRevokeToken(): void
    {
        $apiTokenDto = $this->apiTokenRepository->createToken(identifier: 'to-be-revoked', roles: [RoleEnum::ROLE_ADMIN]);

        $this->apiTokenRepository->revokeToken(token: $apiTokenDto->token);

        $revokedToken = $this->apiTokenRepository->findToken(token: $apiTokenDto->token);

        $this->assertNotNull(actual: $revokedToken);
        $this->assertFalse(condition: $revokedToken->active);
    }

    #[\Override]
    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->apiTokenRepository = self::getContainer()->get(id: ApiTokenRepositoryInterface::class);
    }
}
