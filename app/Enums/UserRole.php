<?php

namespace App\Enums;

enum UserRole: string
{
    case Farmer = 'farmer';
    case Buyer = 'buyer';
    case Admin = 'admin';
}
