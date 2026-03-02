<?php

declare(strict_types=1);

namespace App\Domain\ApiToken\Enum;

enum RoleEnum: string
{
    case ROLE_ADMIN = 'ROLE_ADMIN';
    case ROLE_API = 'ROLE_API';

    /**
     * @param list<RoleEnum> $roles
     *
     * @return list<string>
     */
    public static function toStrings(array $roles): array
    {
        return array_map(static fn (self $role) => $role->value, $roles);
    }

    /**
     * @param list<string> $values
     *
     * @return list<RoleEnum>
     */
    public static function fromStrings(array $values): array
    {
        return array_map(self::from(...), $values);
    }
}
