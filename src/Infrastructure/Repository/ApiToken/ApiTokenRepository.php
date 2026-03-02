<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository\ApiToken;

use App\Domain\ApiToken\DTO\ApiTokenDto;
use App\Domain\ApiToken\Enum\RoleEnum;
use App\Domain\ApiToken\Repository\ApiTokenRepositoryInterface;
use App\Infrastructure\Entity\ApiTokenOrmEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class ApiTokenRepository implements ApiTokenRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    #[\Override]
    public function findValidToken(string $token): ?ApiTokenDto
    {
        $queryBuilder = $this->entityManager->createQueryBuilder();

        $queryBuilder->select('t')
            ->from(ApiTokenOrmEntity::class, 't')
            ->andWhere('t.token = :token')
            ->andWhere('t.active = true')
            ->setParameter('token', $token);

        $queryBuilder->andWhere('t.expiresAt IS NULL OR t.expiresAt > :now')
            ->setParameter('now', new \DateTimeImmutable());

        $result = $queryBuilder->getQuery()->getOneOrNullResult();

        if (null === $result) {
            return null;
        }

        return $result->toDto();
    }

    /**
     * @param list<RoleEnum> $roles
     */
    #[\Override]
    public function createToken(string $identifier, array $roles, ?\DateTimeImmutable $expiresAt = null, ?string $token = null): ApiTokenDto
    {
        $tokenValue = $token ?? bin2hex(random_bytes(32));

        $token = new ApiTokenOrmEntity(token: $tokenValue, identifier: $identifier, roles: RoleEnum::toStrings($roles), expiresAt: $expiresAt);

        $this->entityManager->persist($token);
        $this->entityManager->flush();

        return $token->toDto();
    }

    #[\Override]
    public function revokeToken(string $token): void
    {
        $queryBuilder = $this->entityManager->createQueryBuilder();

        $result = $queryBuilder->select('t')
            ->from(ApiTokenOrmEntity::class, 't')
            ->andWhere('t.token = :token')
            ->setParameter('token', $token)
            ->getQuery()
            ->getOneOrNullResult();

        if (null === $result) {
            return;
        }

        $result->active = false;
        $this->entityManager->persist($result);
        $this->entityManager->flush();
    }

    #[\Override]
    public function findToken(string $token): ?ApiTokenDto
    {
        $queryBuilder = $this->entityManager->createQueryBuilder();

        $queryBuilder->select('t')
            ->from(ApiTokenOrmEntity::class, 't')
            ->andWhere('t.token = :token')
            ->setParameter('token', $token);

        $result = $queryBuilder->getQuery()->getOneOrNullResult();

        if (null === $result) {
            return null;
        }

        return $result->toDto();
    }
}
