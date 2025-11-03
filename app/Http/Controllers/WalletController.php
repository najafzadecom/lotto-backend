<?php

namespace App\Http\Controllers;

use App\Http\Requests\Wallet\DepositRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    /**
     * Display the user's wallet information.
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'balance' => $user->balance,
            'formattedBalance' => number_format($user->balance, 2) . ' AZN',
        ]);
    }

    /**
     * Add funds to the user's wallet.
     */
    public function deposit(DepositRequest $request): JsonResponse
    {

        $user = $request->user();
        $amount = $request->amount;

        try {
            DB::beginTransaction();

            $newBalance = $user->addFunds($amount);

            DB::commit();

            return response()->json([
                'message' => 'Balance successfully increased!',
                'balance' => $newBalance,
                'formattedBalance' => number_format($newBalance, 2) . ' AZN',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'An error occurred while increasing the balance.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the user's transaction history.
     */
    public function transactions(Request $request): JsonResponse
    {
        $user = $request->user();

        $transactions = $user->transactions()
            ->with('ticket.draw')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($transaction) {
                $description = $transaction->description;

                // Add ticket details if available
                if ($transaction->ticket) {
                    $description .= ' (' . $transaction->ticket->draw->name . ')';
                }

                return [
                    'id' => $transaction->id,
                    'type' => $transaction->type,
                    'amount' => $transaction->formattedAmount(),
                    'date' => $transaction->created_at->format('Y-m-d'),
                    'description' => $description,
                ];
            });

        return response()->json([
            'transactions' => $transactions
        ]);
    }

    /**
     * Get wallet statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = $request->user();

        $totalDeposits = $user->transactions()
            ->where('type', 'deposit')
            ->sum('amount');

        $totalSpent = $user->transactions()
            ->where('type', 'purchase')
            ->sum('amount');

        $totalWinnings = $user->transactions()
            ->where('type', 'win')
            ->sum('amount');

        $ticketsPurchased = $user->tickets()->count();
        $winningTickets = $user->tickets()->where('is_winner', true)->count();

        return response()->json([
            'statistics' => [
                'totalDeposits' => number_format(abs($totalDeposits), 2) . ' AZN',
                'totalSpent' => number_format(abs($totalSpent), 2) . ' AZN',
                'totalWinnings' => number_format($totalWinnings, 2) . ' AZN',
                'ticketsPurchased' => $ticketsPurchased,
                'winningTickets' => $winningTickets,
                'winRate' => $ticketsPurchased > 0 ? round(($winningTickets / $ticketsPurchased) * 100, 2) . '%' : '0%',
            ]
        ]);
    }
}
