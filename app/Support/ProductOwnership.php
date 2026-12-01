<?php

namespace App\Support;

class ProductOwnership
{
    public static function allows(int $userId, ?int $ownerId, ?string $role = null): bool
    {
        if ($role === 'admin') {
            return true;
        }

        if ($ownerId === null) {
            return false;
        }

        return $userId === $ownerId;
    }

    public static function stockStatus(int $stock): string
    {
        if ($stock <= 0) {
            return 'habis';
        }

        if ($stock <= 5) {
            return 'menipis';
        }

        return 'tersedia';
    }
}
