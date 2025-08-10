<?php

namespace Database\Seeders;

use App\Models\Investor;
use Faker\Factory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InvestorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Investor::truncate();

        $faker = Factory::create();

        for ($i = 0; $i < 20; $i++) {
            Investor::create([
                'name' => $faker->name,
                'available_funds' => $faker->numberBetween(50000, 200000),
            ]);
        }
    }
}
