<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case ReferenceSubmitted = 'reference_submitted';
    case Confirmed = 'confirmed';
    case Failed = 'failed';
}
