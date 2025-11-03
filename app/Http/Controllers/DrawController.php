<?php

namespace App\Http\Controllers;

use App\Http\Requests\DrawStoreRequest;
use App\Http\Requests\DrawUpdateRequest;
use App\Models\Draw;
use Illuminate\Http\JsonResponse;

class DrawController extends Controller
{
    /**
     * Display a listing of active draws.
     */
    public function index(): JsonResponse
    {
        $draws = Draw::query()
            ->where('is_active', true)
            ->where('is_completed', false)
            ->where('end_time', '>', now())
            ->get()
            ->map(function ($draw) {
                return [
                    'id' => $draw->id,
                    'name' => $draw->name,
                    'prize' => $draw->formattedPrize(),
                    'ticketPrice' => $draw->formattedTicketPrice(),
                    'endTime' => $draw->end_time,
                    'timeLeft' => $draw->timeLeft(),
                ];
            });

        return response()->json([
            'draws' => $draws
        ]);
    }

    /**
     * Display the specified draw.
     */
    public function show(Draw $draw): JsonResponse
    {
        if (!$draw->is_active) {
            return response()->json([
                'message' => 'Draw is not active.'
            ], 404);
        }

        return response()->json([
            'draw' => [
                'id' => $draw->id,
                'name' => $draw->name,
                'prize' => $draw->formattedPrize(),
                'ticketPrice' => $draw->ticket_price,
                'endTime' => $draw->end_time,
                'timeLeft' => $draw->timeLeft(),
                'maxNumbers' => $draw->max_numbers,
                'numbersToSelect' => $draw->numbers_to_select,
                'isCompleted' => $draw->is_completed,
                'winningNumbers' => $draw->winning_numbers,
            ]
        ]);
    }

    /**
     * Admin method to create a new draw.
     */
    public function store(DrawStoreRequest $request): JsonResponse
    {

        $draw = Draw::query()->create([
            'name' => $request->name,
            'prize' => $request->prize,
            'ticket_price' => $request->ticket_price,
            'end_time' => $request->end_time,
            'max_numbers' => $request->max_numbers,
            'numbers_to_select' => $request->numbers_to_select,
            'is_active' => true,
            'is_completed' => false,
        ]);

        return response()->json([
            'message' => 'Draw successfully created!',
            'draw' => $draw
        ], 201);
    }

    /**
     * Admin method to update a draw.
     */
    public function update(DrawUpdateRequest $request, Draw $draw): JsonResponse
    {

        $draw->update($request->all());

        return response()->json([
            'message' => 'Draw successfully updated!',
            'draw' => $draw
        ]);
    }

    /**
     * Admin method to complete a draw and generate winning numbers.
     */
    public function complete(Draw $draw): JsonResponse
    {
        if ($draw->is_completed) {
            return response()->json([
                'message' => 'Draw is already completed.',
                'winning_numbers' => $draw->winning_numbers
            ]);
        }

        $winningNumbers = $draw->generateWinningNumbers();

        if (!$winningNumbers) {
            return response()->json([
                'message' => 'Draw cannot be completed yet.'
            ], 400);
        }

        return response()->json([
            'message' => 'Draw successfully completed!',
            'winning_numbers' => $winningNumbers
        ]);
    }
}
