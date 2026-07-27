<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\DriverStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'driver_status',
        'active_package_id',
        'bags_balance',
        'package_expires_at',
        'is_active',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // This is the Magic! It auto-converts DB strings into our Enums
    protected $casts = [
        'password' => 'hashed',
        'role' => UserRole::class,
        'driver_status' => DriverStatus::class,
        'package_expires_at' => 'date',
        'is_active' => 'boolean',
        'bags_balance' => 'integer',
    ];

    // Relationships
    public function package()
    {
        return $this->belongsTo(Package::class, 'active_package_id');
    }

    public function ordersAsCustomer()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function tasksAsDriver()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class);
    }
}
