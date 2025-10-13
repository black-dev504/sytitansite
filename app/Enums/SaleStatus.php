<?php

namespace App\Enums;

enum SaleStatus:int
{
    case NOTFORSALE = 0;
    case FORSALE = 1;
    case RESERVED = 2;
    case SOLD = 3;



    public function classes(): array
    {
        return match ($this) {
            self::FORSALE => [
                'text' => 'text-green-700',
                'dot' => 'bg-green-700',
                'bg' => 'bg-green-100',
            ],
            self::NOTFORSALE => [
                'text' => 'text-orange-700',
                'dot' => 'bg-orange-700',
                'bg' => 'bg-orange-100',
            ],
            self::RESERVED => [
                'text' => 'text-yellow-700',
                'dot' => 'bg-yellow-700',
                'bg' => 'bg-yellow-100',
            ],

            self::SOLD => [
                'text' => 'text-gray-700',
                'dot' => 'bg-zinc-700',
                'bg' => 'bg-zinc-100',
            ],
        };

    }

    public function label():string
    {
        return match ($this) {
            self::FORSALE => 'For Sale',
            self::NOTFORSALE => 'Not For Sale',
            self::RESERVED => 'Reserved',
            self::SOLD => 'Sold',
        };
    }
    public function getStringValue():string
    {
        return match ($this) {
            self::FORSALE => 'Available for sale',
            self::NOTFORSALE => 'Not available for sale',
            self::RESERVED => 'Reserved',
            self::SOLD => 'Sold',
        };
    }
}
