<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bags_count',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
        'bags_count' => 'integer',
    ];

    // A package has many subscribed users
    public function users()
    {
        return $this->hasMany(User::class, 'active_package_id');
    }
}
