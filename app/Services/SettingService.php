<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingService
{
    public function getAll(): Collection
    {
        return Setting::pluck('value', 'key');
    }

    public function updateMany(array $settings): Collection
    {
        foreach ($settings as $setting) {
            $value = $setting['value'] ?? null;

            // Normalize booleans/numbers into consistent string storage
            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            } elseif ($value !== null) {
                $value = (string) $value;
            }

            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $value]
            );
        }

        return $this->getAll();
    }
}
