<?php

namespace app\enums;

enum ContentStatus: string
{

    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case DELETED = 'deleted';

}
