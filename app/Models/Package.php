<?php

namespace App\Models;

use App\Enums\PackageType;
use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory, HasActiveScope;

    protected $fillable = [
        'name',
        'type',
        'bags_count',
        'price',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'is_active' => 'boolean',
        'bags_count' => 'integer',
        'type' => PackageType::class,
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'active_package_id');
    }
}