<?php

namespace App\Models;

use App\Traits\HasActiveScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory, HasActiveScope;
    
    protected $fillable = ['garment_id', 'name', 'price', 'estimated_hours', 'is_active'];
    protected $casts = [
        'price' => 'float',
        'estimated_hours' => 'integer',
        'is_active' => 'boolean',
    ];

    public function garment()
    {
        return $this->belongsTo(Garment::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
