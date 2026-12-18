<?php

namespace App\Enum;

enum ReviewableTypeEnum: string
{
    case PRODUCT = 'product';
    case ORDER = 'order';
}
