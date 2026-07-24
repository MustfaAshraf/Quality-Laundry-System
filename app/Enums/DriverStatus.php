<?php

namespace App\Enums;

enum DriverStatus: string
{
    case AVAILABLE = 'available';
    case BUSY = 'busy';
    case OFFLINE = 'offline';
}