<?php

namespace Database\Seeders;

use App\Models\Lead;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lead::truncate();

        $faker = Factory::create();

        for ($i = 0; $i < 30; $i++) {
            Lead::create([
                'merchant_name' => $faker->company,
                'requested_amount' => $faker->numberBetween(10000, 100000),
                'lead_score' => $faker->numberBetween(50, 100),
                'status' => 'new',
                'assigned_investor_id' => null,
            ]);
        }
    }
}
