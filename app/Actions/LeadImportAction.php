<?php

namespace App\Actions;

use App\Models\Lead;
use App\Support\FinanceHelper;
use Illuminate\Support\Str;

class LeadImportAction
{
    public function executeFromCsv(string $path = null, int $chunkRows = 500): void
    {
        $path = $path ?? 'storage\app\public\mock\leads.csv';
        $fullPath = storage_path('app/' . $path);

        if (!file_exists($fullPath)) {
            return;
        }

        $file = new \SplFileObject($fullPath);
        $file->setFlags(\SplFileObject::READ_CSV | \SplFileObject::SKIP_EMPTY);
        $file->setCsvControl(',');

        $headers = [];
        $buffer = [];
        $rowCount = 0;

        foreach ($file as $row) {
            if ($row === [null]) continue;
            if (empty($headers)) {
                $headers = array_map(fn($h) => Str::snake(trim($h)), $row);
                continue;
            }

            $assoc = [];
            foreach ($headers as $i => $h) {
                $assoc[$h] = $row[$i] ?? null;
            }

            $lead = [
                'merchant_name'     => $assoc['merchant_name'] ?? 'Unknown Merchant',
                'requested_amount'  => isset($assoc['requested_amount']) ? (float)$assoc['requested_amount'] : 0,
                'lead_score'        => isset($assoc['lead_score']) ? (int)$assoc['lead_score'] : 0,
                'status'            => $assoc['status'] ?? 'new',
                'assigned_investor_id' => null,
            ];

            $buffer[] = $lead;
            $rowCount++;

            if ($rowCount >= $chunkRows) {
                $this->insertChunk($buffer);
                $buffer = [];
                $rowCount = 0;
            }
        }

        if (!empty($buffer)) {
            $this->insertChunk($buffer);
        }
    }

    /**
     * Insert chunk (use upsert to avoid duplicates by merchant_name+requested_amount)
     *
     * @param array $rows
     * @return void
     */
    protected function insertChunk(array $rows): void
    {
        foreach ($rows as $row) {
            Lead::updateOrCreate(
                [
                    'merchant_name' => $row['merchant_name'],
                    'requested_amount' => $row['requested_amount']
                ],
                [
                    'lead_score' => $row['lead_score'],
                    'status' => $row['status'],
                    'assigned_investor_id' => $row['assigned_investor_id']
                ]
            );
        }
    }
}
