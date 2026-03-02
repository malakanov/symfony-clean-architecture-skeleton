<?php

declare(strict_types=1);

namespace App\Domain\HealthCheck\DTO;

use App\Domain\HealthCheck\Enum\HealthStatusEnum;
use OpenApi\Attributes as OA;

#[OA\Schema(schema: 'SystemStatusDto', properties: [
    new OA\Property(property: 'status', type: 'string', enum: ['healthy', 'degraded', 'unhealthy']),
    new OA\Property(property: 'message', type: 'string', nullable: true),
    new OA\Property(property: 'checked_at', type: 'string', format: 'date-time'),
    new OA\Property(property: 'details', type: 'object', additionalProperties: new OA\AdditionalProperties()),
], type: 'object')]
final readonly class SystemStatusDto implements \JsonSerializable
{
    /**
     * @param array<string, mixed> $details
     */
    public function __construct(
        public HealthStatusEnum $healthStatusEnum,
        public \DateTimeImmutable $checkedAt,
        public array $details = [],
        public ?string $message = null,
    ) {
    }

    /**
     * @return array{status: string, message: ?string, checked_at: string, details: array<string, mixed>}
     */
    #[\Override]
    public function jsonSerialize(): array
    {
        return [
            'status' => $this->healthStatusEnum->value,
            'message' => $this->message ?? $this->healthStatusEnum->getDescription(),
            'checked_at' => $this->checkedAt->format(\DateTimeImmutable::ATOM),
            'details' => $this->details,
        ];
    }

    public function getHttpStatusCode(): int
    {
        return $this->healthStatusEnum->getHttpStatusCode();
    }

    public function isHealthy(): bool
    {
        return HealthStatusEnum::HEALTHY === $this->healthStatusEnum;
    }

    public function isDegraded(): bool
    {
        return HealthStatusEnum::DEGRADED === $this->healthStatusEnum;
    }

    public function isUnhealthy(): bool
    {
        return HealthStatusEnum::UNHEALTHY === $this->healthStatusEnum;
    }
}
