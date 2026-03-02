<?php

declare(strict_types=1);

namespace App\Domain\HealthCheck\Event;

use App\Domain\HealthCheck\DTO\SystemStatusDto;

readonly class HealthCheckedEvent
{
    public function __construct(public SystemStatusDto $systemStatusDto)
    {
    }
}
