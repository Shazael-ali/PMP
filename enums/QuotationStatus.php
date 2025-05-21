<?php

namespace app\enums;

enum QuotationStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case SENT = 'sent';
    

    public static function listData()
    {
        return [
            self::DRAFT->value => 'Draft',
            self::PENDING->value => 'Pending',
            self::ACCEPTED->value => 'Accepted',
            self::REJECTED->value => 'Rejected',
            self::SENT->value => 'Sent',
        ];
    }
}
