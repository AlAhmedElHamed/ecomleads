<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use App\Models\SupportTicket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as FakerFactory;
use Illuminate\Support\Facades\DB;

class SupportTicketSeeder extends Seeder
{
    public function run(): void
    {
        $team = Team::first();
        $supportAgents = User::whereHas('roles', function ($query) {
            $query->where('name', 'support');
        })->get();

        if ($supportAgents->isEmpty()) {
            return;
        }

        $customers = User::whereHas('roles', function ($query) {
            $query->where('name', 'customer');
        })->get();

        if ($customers->isEmpty()) {
            return;
        }

        // Create support tickets
        $statuses = ['open', 'in_progress', 'resolved', 'closed'];
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $types = ['technical', 'billing', 'general', 'feature_request'];

        foreach ($customers as $customer) {
            $numTickets = rand(1, 5);
            for ($i = 0; $i < $numTickets; $i++) {
                $agent = $supportAgents->random();
                $status = $statuses[array_rand($statuses)];
                $priority = $priorities[array_rand($priorities)];
                $type = $types[array_rand($types)];

                $ticket = SupportTicket::create([
                    'title' => 'Support Ticket #' . Str::random(8),
                    'description' => 'This is a sample support ticket for testing.',
                    'status' => $status,
                    'priority' => $priority,
                    'type' => $type,
                    'user_id' => $customer->id,
                    'assigned_to' => $agent->id,
                    'team_id' => $team->id,
                    'reference_number' => 'TICKET-' . strtoupper(Str::random(8)),
                    'category' => 'general',
                    'source' => 'web',
                    'due_date' => now()->addDays(rand(1, 7)),
                    'resolution' => $status === 'resolved' || $status === 'closed' ? 'Issue has been resolved.' : null,
                    'resolution_time' => $status === 'resolved' || $status === 'closed' ? now()->subHours(rand(1, 48)) : null,
                    'first_response_time' => now()->subMinutes(rand(5, 60)),
                    'satisfaction_rating' => $status === 'resolved' || $status === 'closed' ? rand(1, 5) : null,
                    'tags' => json_encode(['sample', 'test']),
                ]);
            }
        }

        // Create agent performance metrics
        $faker = FakerFactory::create();
        foreach ($supportAgents as $agent) {
            // Create metrics for the last 30 days
            $ticketsHandled = rand(3, 15);
            // Create performance metrics for the agent
            DB::table('support_staff_performance')->insert([
                'user_id' => $agent->id,
                'team_id' => $team->id,
                'date' => now(),
                'tickets_handled' => $ticketsHandled,
                'tickets_resolved' => rand(1, $ticketsHandled),
                'average_response_time' => $faker->numberBetween(300, 3600), // 5 minutes to 1 hour in seconds
                'average_resolution_time' => $faker->numberBetween(1, 48) * 3600, // Convert hours to seconds
                'customer_satisfaction_score' => $faker->randomFloat(2, 3.5, 5.0),
                'first_response_time' => $faker->numberBetween(60, 1800), // 1 to 30 minutes in seconds
                'resolution_rate' => $faker->randomFloat(2, 60, 95), // percentage
                'response_times' => json_encode([$faker->numberBetween(300, 3600)]),
                'resolution_times' => json_encode([$faker->numberBetween(3600, 172800)]),
                'satisfaction_scores' => json_encode([$faker->randomFloat(2, 3.5, 5.0)]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
