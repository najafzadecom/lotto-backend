<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketStoreRequest;
use App\Models\Draw;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    /**
     * Display a listing of the user's tickets.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $tickets = $user->tickets()
            ->with('draw')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'draw' => [
                        'id' => $ticket->draw->id,
                        'name' => $ticket->draw->name,
                    ],
                    'selectedNumbers' => $ticket->selected_numbers,
                    'purchaseDate' => $ticket->created_at->format('Y-m-d'),
                    'isProcessed' => $ticket->is_processed,
                    'isWinner' => $ticket->is_winner,
                    'matchedNumbers' => $ticket->matched_numbers ?? 0,
                    'prize' => $ticket->formattedPrize(),
                ];
            });

        return response()->json([
            'tickets' => $tickets
        ]);
    }

    /**
     * Store a newly created ticket.
     */
    public function store(TicketStoreRequest $request): JsonResponse
    {
        $user = $request->user();
        $draw = Draw::findOrFail($request->draw_id);

        // Process the ticket purchase in a transaction
        try {
            DB::beginTransaction();

            // Create the ticket
            $ticket = Ticket::create([
                'user_id' => $user->id,
                'draw_id' => $draw->id,
                'selected_numbers' => $request->selected_numbers,
                'is_processed' => false,
                'is_winner' => false,
            ]);

            // Deduct from user's balance
            $user->deductFunds(
                $draw->ticket_price,
                $draw->name . ' - Ticket purchase',
                $ticket->id
            );

            DB::commit();

            return response()->json([
                'message' => 'Ticket successfully purchased!',
                'ticket' => [
                    'id' => $ticket->id,
                    'draw' => [
                        'id' => $draw->id,
                        'name' => $draw->name,
                    ],
                    'selectedNumbers' => $ticket->selected_numbers,
                    'purchaseDate' => $ticket->created_at->format('Y-m-d'),
                ]
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'An error occurred during ticket purchase.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified ticket.
     */
    public function show(Request $request, Ticket $ticket): JsonResponse
    {
        // Check if the ticket belongs to the authenticated user
        if ($ticket->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'You do not have permission to access this ticket.'
            ], 403);
        }

        $ticket->load('draw');

        return response()->json([
            'ticket' => [
                'id' => $ticket->id,
                'draw' => [
                    'id' => $ticket->draw->id,
                    'name' => $ticket->draw->name,
                    'winningNumbers' => $ticket->draw->winning_numbers,
                    'isCompleted' => $ticket->draw->is_completed,
                ],
                'selectedNumbers' => $ticket->selected_numbers,
                'purchaseDate' => $ticket->created_at->format('Y-m-d'),
                'isProcessed' => $ticket->is_processed,
                'isWinner' => $ticket->is_winner,
                'matchedNumbers' => $ticket->matched_numbers ?? 0,
                'prize' => $ticket->formattedPrize(),
            ]
        ]);
    }
}
