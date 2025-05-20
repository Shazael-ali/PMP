<?php

namespace app\enums;

enum QuotationStatus: string
{
    case ACCEPTED = 'accepted';
    case PENDING = 'pending';
    case REJECTED = 'rejected';
    case SENT = 'sent';
    case DRAFT = 'draft';
}
