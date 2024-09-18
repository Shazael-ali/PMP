<?php

namespace app\enums;

enum ServiceStatus: string
{
    case DONE = 'Done';
    case WAITING = 'Waiting for confirmations';
    case CANCEL = 'Cancel';


}
