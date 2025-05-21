<?php
namespace app\enums;

enum InvoiceStatus:string{

    case DRAFT = 'draft';
    case SENT = 'sent';
    case DUE = 'due';
    case PARTIALLY_PAID = 'partially_paid';
    case TOTALLY_PAID = 'totally_paid';
}

?>
