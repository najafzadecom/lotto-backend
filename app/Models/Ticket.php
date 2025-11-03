<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'draw_id',
        'selected_numbers',
        'matched_numbers',
        'prize_amount',
        'is_winner',
        'is_processed',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'selected_numbers' => 'array',
        'matched_numbers' => 'integer',
        'prize_amount' => 'decimal:2',
        'is_winner' => 'boolean',
        'is_processed' => 'boolean',
    ];

    /**
     * Get the user that owns the ticket.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the draw that the ticket is for.
     */
    public function draw()
    {
        return $this->belongsTo(Draw::class);
    }

    /**
     * Get the transactions for the ticket.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Process the result of the ticket.
     */
    public function processResult($winningNumbers)
    {
        if ($this->is_processed) {
            return;
        }

        $matched = 0;
        foreach ($this->selected_numbers as $number) {
            if (in_array($number, $winningNumbers)) {
                $matched++;
            }
        }

        $this->matched_numbers = $matched;

        // Determine prize based on matched numbers
        $prizeAmount = $this->calculatePrize($matched);

        if ($prizeAmount > 0) {
            $this->is_winner = true;
            $this->prize_amount = $prizeAmount;

            // Add winnings to user's balance
            $this->user->addWinnings(
                $prizeAmount,
                $this->draw->name . ' - Qazanc',
                $this->id
            );
        }

        $this->is_processed = true;
        $this->save();

        return $matched;
    }

    /**
     * Calculate the prize based on matched numbers.
     */
    private function calculatePrize($matched)
    {
        $draw = $this->draw;

        // Prize distribution logic
        switch ($matched) {
            case 6: // Jackpot
                return $draw->prize;
            case 5:
                return $draw->prize * 0.05; // 5% of jackpot
            case 4:
                return $draw->prize * 0.01; // 1% of jackpot
            case 3:
                return $draw->ticket_price * 5; // 5x ticket price
            default:
                return 0;
        }
    }

    /**
     * Format the prize amount.
     */
    public function formattedPrize()
    {
        if (!$this->prize_amount) {
            return '-';
        }

        return number_format($this->prize_amount, 2) . ' AZN';
    }
}
