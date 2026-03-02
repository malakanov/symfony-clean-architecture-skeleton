<?php

declare(strict_types=1);

namespace App\Tests\Fixtures;

readonly class SimpleObject
{
    public function __construct(
        public string $name,
        public int $value,
    ) {
    }
}
