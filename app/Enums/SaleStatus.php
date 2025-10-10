<?php

namespace App\Enums;

enum SaleStatus:int
{
    case FORSALE = 0;
    case NOTFORSALE = 1;

    public function getStringValue():string
    {
        return match ($this) {
            self::FORSALE => 'Available for sale',
            self::NOTFORSALE => 'Not available for sale',
        };
    }
}
