<?php

namespace App\Console\Commands;

use App\Services\CreatorRewardService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:release-creator-rewards')]
#[Description('Release creator rewards whose fulfillment and return windows have passed')]
class ReleaseCreatorRewards extends Command
{
    public function handle(CreatorRewardService $creatorRewardService): int
    {
        $releasedCount = $creatorRewardService->releaseDue();
        $this->info("Released {$releasedCount} creator reward(s) to the eligible ledger.");

        return self::SUCCESS;
    }
}
