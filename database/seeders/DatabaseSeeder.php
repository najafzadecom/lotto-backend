<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Draw;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'balance' => 100,
        ]);

        // Create draws
        Draw::create([
            'name' => 'Həftəlik Super Loto',
            'prize' => 50000,
            'ticket_price' => 5,
            'end_time' => Carbon::now()->addDays(2),
            'max_numbers' => 49,
            'numbers_to_select' => 6,
            'is_active' => true,
            'is_completed' => false,
        ]);

        Draw::create([
            'name' => 'Mega Jackpot',
            'prize' => 100000,
            'ticket_price' => 10,
            'end_time' => Carbon::now()->addDays(5),
            'max_numbers' => 49,
            'numbers_to_select' => 6,
            'is_active' => true,
            'is_completed' => false,
        ]);

        Draw::create([
            'name' => 'Gündəlik Şans',
            'prize' => 10000,
            'ticket_price' => 2,
            'end_time' => Carbon::now()->addHours(12),
            'max_numbers' => 36,
            'numbers_to_select' => 6,
            'is_active' => true,
            'is_completed' => false,
        ]);

        // Create a completed draw with results
        $completedDraw = Draw::create([
            'name' => 'Keçmiş Çəkiliş',
            'prize' => 25000,
            'ticket_price' => 5,
            'end_time' => Carbon::now()->subDays(3),
            'max_numbers' => 36,
            'numbers_to_select' => 6,
            'is_active' => true,
            'is_completed' => true,
            'winning_numbers' => [5, 12, 23, 28, 31, 45],
        ]);

        // Create a ticket for the completed draw
        $ticket = $user->tickets()->create([
            'draw_id' => $completedDraw->id,
            'selected_numbers' => [5, 12, 23, 28, 31, 42],
            'matched_numbers' => 5,
            'prize_amount' => 25,
            'is_winner' => true,
            'is_processed' => true,
        ]);

        // Create transaction for the winning ticket
        $user->transactions()->create([
            'type' => 'win',
            'amount' => 25,
            'description' => 'Gündəlik Şans - Qazanc',
            'ticket_id' => $ticket->id,
        ]);
    }
}
