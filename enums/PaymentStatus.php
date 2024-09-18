<?php

namespace app\enums;

enum PaymentStatus: string
{

    case PAID = 'Paid';
    case WAITING = 'Waiting for confirmations';
    case CANCEL = 'Cancel';
}
