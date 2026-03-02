<?php

declare(strict_types=1);

namespace App\Infrastructure\Entity;

use App\Domain\ApiToken\DTO\ApiTokenDto;
use App\Domain\ApiToken\Enum\RoleEnum;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'api_tokens')]
class ApiTokenOrmEntity
{
    /**
     * @param list<string> $roles
     */
    public function __construct(
        #[ORM\Column(length: 255, unique: true)]
        public string $token,
        #[ORM\Column(length: 255)]
        public string $identifier,
        #[ORM\Column(type: Types::JSON)]
        public array $roles = ['ROLE_API'],
        #[ORM\Column(type: Types::BOOLEAN)]
        public bool $active = true,
        #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
        public ?\DateTimeImmutable $expiresAt = null,
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        public ?int $id = null,
    ) {
    }

    public function toDto(): ApiTokenDto
    {
        return new ApiTokenDto(
            id: $this->id ?? 0,
            token: $this->token,
            identifier: $this->identifier,
            roles: RoleEnum::fromStrings($this->roles),
            active: $this->active,
            expiresAt: $this->expiresAt,
        );
    }
}
