<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'driver_id',
        'order_type',
        'status',
        'payment_status',
        'delivery_fee',
        'total_amount',
        'pickup_date',
        'delivery_date',
        'delivery_address',
        'notes'
    ];

    protected $casts = [
        'delivery_fee' => 'float',
        'total_amount' => 'float',
        'pickup_date' => 'date',
        'delivery_date' => 'date',
        'status' => OrderStatus::class,
    ];

    public function customer()
    {
        // Nullable: if a customer account is permanently deleted, past orders
        // are preserved for business/financial records, just detached from the user.
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }
}
