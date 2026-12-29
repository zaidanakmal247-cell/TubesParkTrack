<?php

namespace App\Enums;

enum UserRole: string
{
    case Pengendara = 'pengendara';
    case Petugas = 'petugas';

    public function label(): string
    {
        return match ($this) {
            self::Pengendara => 'Pengendara',
            self::Petugas => 'Petugas',
        };
    }

    public static function resolve(self|string|null $role): ?self
    {
        if ($role instanceof self) {
            return $role;
        }

        $value = strtolower(trim((string) $role));

        return match ($value) {
            'user', 'pengendara' => self::Pengendara,
            'officer', 'admin', 'petugas' => self::Petugas,
            default => null,
        };
    }
}
