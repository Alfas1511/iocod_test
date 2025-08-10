<?php

namespace App\Console\Commands;

use App\Actions\LeadImportAction;
use App\Jobs\AssignDealsJob;
use Illuminate\Console\Command;

class FundDeals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fund-deals {--file= : storage\app\public\mock\leads.csv}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import leads and assign deals';

    /**
     * Execute the console command.
     */
    // public function handle()
    // {
    //     $this->info('Importing leads...');
    //     $data = $this->mockData();
    //     (new LeadImportAction())->execute($data);

    //     $this->info('Dispatching deal assignment job...');
    //     AssignDealsJob::dispatch();
    //     $this->info('All done.');
    // }

    // private function mockData(): array
    // {
    //     return [
    //         ['merchant_name' => 'ABC Traders', 'requested_amount' => 50000, 'lead_score' => 85, 'assigned_investor_id' => 1],
    //         ['merchant_name' => 'XYZ Store', 'requested_amount' => 20000, 'lead_score' => 60, 'assigned_investor_id' => 2]
    //     ];
    // }

    public function handle(): int
    {
        $file = $this->option('file') ?? 'public\mock\leads.csv';

        $this->info("Starting lead import from storage/app/{$file} ...");
        (new LeadImportAction())->executeFromCsv($file, 500);
        $this->info('Lead import complete.');

        $this->info('Dispatching AssignDealsJob...');
        AssignDealsJob::dispatch();
        $this->info('AssignDealsJob dispatched — run queue worker to process jobs.');

        return 0;
    }
}
