<?php

namespace App\Enums;

enum DogStatus:int
{
    case ACTIVE = 0;
    case PENDING = 1;
    case SUSPENDED = 2;

    public function classes(): array
    {
        return match ($this) {
            self::ACTIVE => [
                'text' => 'text-green-700',
                'dot' => 'bg-green-700',
                'bg' => 'bg-green-100',
            ],
            self::SUSPENDED => [
                'text' => 'text-orange-700',
                'dot' => 'bg-orange-700',
                'bg' => 'bg-orange-100',
            ],
            self::PENDING => [
                'text' => 'text-yellow-700',
                'dot' => 'bg-yellow-700',
                'bg' => 'bg-yellow-100',
            ],
        };

    }

    public function label():string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::SUSPENDED => 'Suspended',
            self::PENDING => 'Pending',
        };
    }
}
