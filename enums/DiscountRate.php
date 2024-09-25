<?php

namespace app\enums;

enum DiscountRate: string
{
    case pourcentage = '%';
    case cache = 'amount';
}
