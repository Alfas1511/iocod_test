<?php

namespace App\Jobs;

use App\Models\Deal;
use App\Models\Investor;
use App\Models\Lead;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class AssignDealsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('AssignDealsJob started');

        Lead::where('lead_score', '>=', 80)
            ->where('status', 'new')
            ->chunk(50, function ($leads) {
                foreach ($leads as $lead) {
                    $investor = Investor::where('available_funds', '>=', $lead->requested_amount)->first();

                    if ($investor) {
                        $deal = Deal::create([
                            'lead_id'       => $lead->id,
                            'investor_id'   => $investor->id,
                            'funded_amount' => $lead->requested_amount,
                            'status'        => 'funded'
                        ]);

                        $lead->update([
                            'status'               => 'assigned',
                            'assigned_investor_id' => $investor->id
                        ]);

                        $investor->decrement('available_funds', $lead->requested_amount);

                        Log::info("Lead {$lead->id} ({$lead->merchant_name}) assigned to Investor {$investor->id} ({$investor->name}), Deal ID {$deal->id}");
                    } else {
                        Log::warning("No investor found for Lead {$lead->id} ({$lead->merchant_name}) — Requested: {$lead->requested_amount}");
                    }
                }
            });

        Log::info('AssignDealsJob completed');
    }
}
