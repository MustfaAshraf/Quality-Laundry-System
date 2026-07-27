<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'name'               => $this->name,
            'email'              => $this->email,
            'phone'              => $this->phone,
            'role'               => $this->role,
            'driver_status'      => $this->driver_status,
            'address'            => $this->address,
            'is_active'          => $this->is_active,
            'bags_balance'       => $this->bags_balance,
            'active_package_id'  => $this->active_package_id,
            'package_expires_at' => $this->package_expires_at,
        ];
    }
}