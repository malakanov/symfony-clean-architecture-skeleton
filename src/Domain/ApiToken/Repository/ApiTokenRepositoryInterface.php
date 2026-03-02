<?php

declare(strict_types=1);

namespace App\Domain\ApiToken\Repository;

use App\Domain\ApiToken\DTO\ApiTokenDto;
use App\Domain\ApiToken\Enum\RoleEnum;

interface ApiTokenRepositoryInterface
{
    public function findValidToken(string $token): ?ApiTokenDto;

    public function findToken(string $token): ?ApiTokenDto;

    /**
     * @param list<RoleEnum> $roles
     */
    public function createToken(string $identifier, array $roles, ?\DateTimeImmutable $expiresAt = null, ?string $token = null): ApiTokenDto;

    public function revokeToken(string $token): void;
}
