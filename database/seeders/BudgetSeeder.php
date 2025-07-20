<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\Budget;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $platforms = ['facebook', 'instagram', 'tiktok', 'snapchat', 'linkedin'];

        foreach ($teams as $team) {
            // Create monthly budget
            $amount = rand(5000, 20000);
            $monthlyBudget = Budget::create([
                'user_id' => $team->owner->id,
                'budgetable_type' => Team::class,
                'budgetable_id' => $team->id,
                'amount' => $amount,
                'currency' => 'USD',
                'period' => 'monthly',
                'start_date' => now()->startOfMonth(),
                'end_date' => now()->endOfMonth(),
                'status' => 'active',
                'spend_cap' => $amount * 1.2,
                'remaining_budget' => $amount,
                'metadata' => [
                    'threshold_percentage' => 80,
                    'notification_email' => true,
                    'notification_slack' => true,
                    'spend_limit_daily' => rand(200, 500),
                    'spend_limit_weekly' => rand(1000, 3000),
                ],
            ]);

            // Create budget logs for each platform
            foreach ($platforms as $platform) {
                $spendAmount = rand(100, 1000);
                
                DB::table('budget_logs')->insert([
                    'budget_id' => $monthlyBudget->id,
                    'amount' => $spendAmount,
                    'type' => 'spend',
                    'description' => "Ad spend for {$platform}",
                    'reference_type' => 'platform',
                    'reference_id' => $platform,
                    'metadata' => json_encode(['platform' => $platform]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Update remaining budget
                $monthlyBudget->remaining_budget -= $spendAmount;
                $monthlyBudget->save();
            }

        }
    }
}
