<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateExpiredSubscriptions extends Command
{
    protected $signature = 'subscriptions:update-expired';
    protected $description = 'Update expired subscriptions and mark them as rejected';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $subscriptions = Subscription::active()->get();

        foreach ($subscriptions as $subscription) {
            if ($subscription->created_at->addMonth()->endOfDay()->isPast()) {
                $subscription->markAsExpired();
                Log::info("Subscription ID {$subscription->id} has been marked as expired.");
            }
        }

        $this->info('Expired subscriptions have been updated.');
    }
}
