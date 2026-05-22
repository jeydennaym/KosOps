<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class GenerateMonthlyBills extends Command
{
    protected $signature   = 'billing:generate';
    protected $description = 'Generate monthly bills for all active tenants and mark overdue bills as telat';

    public function __construct(private readonly BillingService $billingService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('⚙  Running billing engine...');

        // 1. Generate new bills
        $stats = $this->billingService->generateMonthlyBills();
        $this->info("✅ Generated : {$stats['generated']} tagihan");
        $this->info("⏩ Skipped   : {$stats['skipped']} (already exists or not due)");

        if ($stats['errors'] > 0) {
            $this->warn("⚠  Errors    : {$stats['errors']} (check laravel.log)");
        }

        // 2. Update overdue status
        $overdueCount = $this->billingService->updateOverdueStatus();
        $this->info("🔴 Marked as telat: {$overdueCount} tagihan");

        $this->info('✔  Billing engine finished.');

        return self::SUCCESS;
    }
}
