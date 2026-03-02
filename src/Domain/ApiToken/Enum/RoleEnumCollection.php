<?php

declare(strict_types=1);

namespace App\Domain\ApiToken\Enum;

use App\Domain\AbstractCollection;

/**
 * @extends AbstractCollection<RoleEnum>
 */
class RoleEnumCollection extends AbstractCollection
{
    #[\Override]
    protected function getType(): string
    {
        return RoleEnum::class;
    }
}
