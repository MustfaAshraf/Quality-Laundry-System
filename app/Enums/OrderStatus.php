<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case ACCEPTED = 'accepted';
    case PICKUP_ASSIGNED = 'pickup_assigned';
    case PICKED_UP = 'picked_up';
    case PROCESSING = 'processing';
    case READY = 'ready';
    case DELIVERY_ASSIGNED = 'delivery_assigned';
    case OUT_FOR_DELIVERY = 'out_for_delivery';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
}
