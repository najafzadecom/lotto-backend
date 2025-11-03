<?php

namespace App\Http\Controllers;

use App\Models\Draw;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    /**
     * Display a listing of the user's results.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // Get user's tickets for completed draws
        $results = Ticket::where('user_id', $user->id)
            ->where('is_processed', true)
            ->with('draw')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'name' => $ticket->draw->name,
                    'date' => $ticket->updated_at->format('Y-m-d'),
                    'numbers' => $ticket->draw->winning_numbers,
                    'myNumbers' => $ticket->selected_numbers,
                    'matched' => $ticket->matched_numbers ?? 0,
                    'prize' => $ticket->formattedPrize(),
                    'status' => $ticket->is_winner ? 'won' : 'lost',
                ];
            });

        return response()->json([
            'results' => $results
        ]);
    }

    /**
     * Display all completed draws (public results).
     */
    public function publicResults(): JsonResponse
    {
        $completedDraws = Draw::where('is_completed', true)
            ->orderBy('end_time', 'desc')
            ->get()
            ->map(function ($draw) {
                return [
                    'id' => $draw->id,
                    'name' => $draw->name,
                    'date' => $draw->end_time->format('Y-m-d'),
                    'winningNumbers' => $draw->winning_numbers,
                    'prize' => $draw->formattedPrize(),
                ];
            });

        return response()->json([
            'completedDraws' => $completedDraws
        ]);
    }

    /**
     * Display specific draw result with statistics.
     */
    public function drawResult(Draw $draw): JsonResponse
    {
        if (!$draw->is_completed) {
            return response()->json([
                'message' => 'Çəkiliş hələ tamamlanmayıb.'
            ], 404);
        }

        // Get statistics for this draw
        $totalTickets = $draw->tickets()->count();
        $winningTickets = $draw->tickets()->where('is_winner', true)->count();
        $totalPrizeAmount = $draw->tickets()->where('is_winner', true)->sum('prize_amount');

        // Get distribution of matched numbers
        $matchDistribution = [
            0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0
        ];

        $matchCounts = $draw->tickets()
            ->where('is_processed', true)
            ->selectRaw('matched_numbers, count(*) as count')
            ->groupBy('matched_numbers')
            ->get();

        foreach ($matchCounts as $match) {
            $matchDistribution[$match->matched_numbers] = $match->count;
        }

        return response()->json([
            'draw' => [
                'id' => $draw->id,
                'name' => $draw->name,
                'date' => $draw->end_time->format('Y-m-d'),
                'winningNumbers' => $draw->winning_numbers,
                'prize' => $draw->formattedPrize(),
            ],
            'statistics' => [
                'totalTickets' => $totalTickets,
                'winningTickets' => $winningTickets,
                'totalPrizeAmount' => number_format($totalPrizeAmount, 2) . ' AZN',
                'matchDistribution' => $matchDistribution,
            ]
        ]);
    }

    /**
     * Display the user's specific ticket result.
     */
    public function ticketResult(Request $request, Ticket $ticket): JsonResponse
    {
        // Check if the ticket belongs to the authenticated user
        if ($ticket->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Bu biletə giriş icazəniz yoxdur.'
            ], 403);
        }

        // Check if the draw is completed
        if (!$ticket->draw->is_completed) {
            return response()->json([
                'message' => 'Çəkiliş hələ tamamlanmayıb.'
            ], 404);
        }

        return response()->json([
            'ticket' => [
                'id' => $ticket->id,
                'draw' => [
                    'id' => $ticket->draw->id,
                    'name' => $ticket->draw->name,
                    'date' => $ticket->draw->end_time->format('Y-m-d'),
                ],
                'selectedNumbers' => $ticket->selected_numbers,
                'winningNumbers' => $ticket->draw->winning_numbers,
                'matchedNumbers' => $ticket->matched_numbers,
                'isWinner' => $ticket->is_winner,
                'prize' => $ticket->formattedPrize(),
            ]
        ]);
    }
}
