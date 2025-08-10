<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BankStatement;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BankStatementController extends Controller
{
    public function store(Request $request, $id)
    {
        try {
            $request->validate([
                'statements'   => 'required|array',
                'statements.*' => 'required|file|mimes:pdf,csv'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
        foreach ($request->file('statements') as $file) {
            $path = $file->store("bank-statements/$id", 'public');
            BankStatement::create([
                'merchant_id' => $id,
                'file_path'   => $path,
            ]);
        }
        return response()->json(['message' => 'Statements uploaded successfully']);
    }
}
