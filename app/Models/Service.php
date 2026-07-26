<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable = ['garment_id', 'name', 'price', 'is_active'];
    protected $casts = ['price' => 'float', 'is_active' => 'boolean'];

    public function garment()
    {
        return $this->belongsTo(Garment::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
