<?php

declare(strict_types=1);

namespace App\Domain\ApiToken\DTO;

use App\Domain\ApiToken\Enum\RoleEnum;

readonly class ApiTokenDto
{
    /**
     * @param list<RoleEnum> $roles
     */
    public function __construct(
        public int $id,
        public string $token,
        public string $identifier,
        public array $roles = [],
        public bool $active = true,
        public ?\DateTimeImmutable $expiresAt = null,
    ) {
    }
}
