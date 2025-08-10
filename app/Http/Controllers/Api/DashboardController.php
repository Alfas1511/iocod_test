<?php

namespace App\Http\Controllers\Api;

use App\Actions\LeadImportAction;
use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function importLead(Request $request, LeadImportAction $action)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,csv'
        ]);

        $action->executeFromCsv($request->file);
    }

    public function summary()
    {
        return response()->json([
            'total_leads'         => Lead::count(),
            'high_quality_leads'  => Lead::where('lead_score', '>=', 80)->count(),
            'total_deals'         => Deal::count(),
            'total_funded'        => Deal::sum('funded_amount')
        ]);
    }
}
