<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireUserPackages extends Command
{
    protected $signature = 'app:expire-user-packages';
    protected $description = 'Reset bags_balance and clear subscription for users whose package has expired';

    public function handle(): void
    {
        $expiredUsers = User::whereNotNull('package_expires_at')
            ->where('package_expires_at', '<', now())
            ->get();

        foreach ($expiredUsers as $user) {
            $user->update([
                'bags_balance'       => 0,
                'active_package_id'  => null,
                'package_expires_at' => null,
            ]);
        }

        Log::info("Expired subscriptions processed for {$expiredUsers->count()} user(s).");
        $this->info("Processed {$expiredUsers->count()} expired subscription(s).");
    }
}
