<?php
namespace app\enums;

enum InvoiceStatus:string{

    case DRAFT = 'draft';
    case SENT = 'sent';
    case PAID  = 'paid';
}

?>
