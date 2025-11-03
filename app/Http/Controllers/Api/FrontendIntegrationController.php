<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BuyTicketRequest;
use App\Http\Requests\Api\DepositFundsRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Models\Draw;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FrontendIntegrationController extends Controller
{
    /**
     * User registration
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::query()->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'balance' => 50, // Initial balance
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successfully completed!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'balance' => $user->balance,
            ],
            'token' => $token,
        ]);
    }

    /**
     * User login
     */
    public function login(LoginRequest $request): JsonResponse
    {

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Email or password is incorrect.'
            ], 401);
        }

        $user = User::query()->where('email', $request->email)->first();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged in!',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'balance' => $user->balance,
            ],
            'token' => $token,
        ]);
    }

    /**
     * Get active draws
     */
    public function getActiveDraws(): JsonResponse
    {
        $draws = Draw::query()->where('is_active', true)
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
            'success' => true,
            'draws' => $draws
        ]);
    }

    /**
     * Get draw details
     */
    public function getDrawDetails(Draw $draw): JsonResponse
    {
        if (!$draw || !$draw->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Draw not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'draw' => [
                'id' => $draw->id,
                'name' => $draw->name,
                'prize' => $draw->formattedPrize(),
                'price' => $draw->ticket_price,
                'maxNumbers' => $draw->max_numbers,
                'numbersToSelect' => $draw->numbers_to_select,
            ]
        ]);
    }

    /**
     * Buy ticket
     */
    public function buyTicket(BuyTicketRequest $request): JsonResponse
    {
        $user = $request->user();
        $draw = Draw::find($request->draw_id);

        $ticket = Ticket::create([
            'user_id' => $user->id,
            'draw_id' => $draw->id,
            'selected_numbers' => $request->selected_numbers,
            'is_processed' => false,
            'is_winner' => false,
        ]);

        $user->deductFunds(
            $draw->ticket_price,
            $draw->name . ' - Ticket purchase',
            $ticket->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Ticket successfully purchased!',
            'ticket' => [
                'id' => $ticket->id,
                'draw_name' => $draw->name,
                'selected_numbers' => $ticket->selected_numbers,
            ],
            'balance' => $user->balance,
        ]);
    }

    /**
     * Get user results
     */
    public function getUserResults(Request $request): JsonResponse
    {
        $user = $request->user();

        $results = Ticket::query()
            ->where('user_id', $user->id)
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
            'success' => true,
            'results' => $results
        ]);
    }

    /**
     * Get user wallet information
     */
    public function getWalletInfo(Request $request): JsonResponse
    {
        $user = $request->user();

        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'amount' => $transaction->formattedAmount(),
                    'date' => $transaction->created_at->format('Y-m-d'),
                    'description' => $transaction->description,
                ];
            });

        return response()->json([
            'success' => true,
            'balance' => $user->balance,
            'formattedBalance' => number_format($user->balance, 2) . ' AZN',
            'transactions' => $transactions
        ]);
    }

    /**
     * Increase balance
     */
    public function depositFunds(DepositFundsRequest $request): JsonResponse
    {

        $user = $request->user();
        $amount = $request->amount;

        $newBalance = $user->addFunds($amount);

        return response()->json([
            'success' => true,
            'message' => 'Balance successfully increased!',
            'balance' => $newBalance,
            'formattedBalance' => number_format($newBalance, 2) . ' AZN',
        ]);
    }

    public function getTickets(Request $request): JsonResponse
    {
        $user = $request->user();
        $tickets = $user->tickets()->get();

        return response()->json([
            'success' => true,
            'tickets' => $tickets
        ]);
    }
}
