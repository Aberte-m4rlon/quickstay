<?php

namespace App\Console\Commands;

use App\Services\MindoroAutomationService;
use Illuminate\Console\Command;

class RunMindoroBillingCycleCommand extends Command
{
    protected $signature = 'quickstay:run-billing-cycle {--force : Force invoice generation even if day < configured billing_day}';

    protected $description = 'Run scheduled monthly rent invoice generation, overdue checks, reminders, and reservation expiry in Asia/Manila time';

    public function handle(MindoroAutomationService $automation): int
    {
        $summary = $automation->runDailyCycle((bool) $this->option('force'));

        $this->info('QuickStay Billing Cycle Completed (' . $summary['manila_time'] . ' PHT):');
        foreach ($summary as $key => $val) {
            if ($key !== 'manila_time') {
                $this->line(' - ' . $key . ': ' . $val);
            }
        }

        return self::SUCCESS;
    }
}
