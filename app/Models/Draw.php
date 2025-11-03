<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;

class Draw extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'prize',
        'ticket_price',
        'end_time',
        'max_numbers',
        'numbers_to_select',
        'winning_numbers',
        'is_active',
        'is_completed',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'prize' => 'decimal:2',
        'ticket_price' => 'decimal:2',
        'end_time' => 'datetime',
        'winning_numbers' => 'array',
        'is_active' => 'boolean',
        'is_completed' => 'boolean',
    ];

    /**
     * Get the tickets for the draw.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Check if the draw is still open.
     */
    public function isOpen()
    {
        return $this->is_active && !$this->is_completed && $this->end_time->isFuture();
    }

    /**
     * Format the prize amount.
     */
    public function formattedPrize(): string
    {
        return number_format($this->prize, 2) . ' AZN';
    }

    /**
     * Format the ticket price.
     */
    public function formattedTicketPrice(): string
    {
        return number_format($this->ticket_price, 2) . ' AZN';
    }

    /**
     * Get time left until the draw ends.
     */
    public function timeLeft(): string
    {
        if ($this->end_time->isPast()) {
            return 'Başa çatıb';
        }

        $now = Carbon::now();
        $diff = $now->diff($this->end_time);

        return $diff->d . 'g ' . $diff->h . 's ' . $diff->i . 'd ' . $diff->s . 's';
    }

    /**
     * Generate random winning numbers for the draw.
     */
    public function generateWinningNumbers()
    {
        if ($this->is_completed || !$this->is_active || !$this->end_time->isPast()) {
            return false;
        }

        $numbers = [];
        while (count($numbers) < $this->numbers_to_select) {
            $random = rand(1, $this->max_numbers);
            if (!in_array($random, $numbers)) {
                $numbers[] = $random;
            }
        }

        sort($numbers);
        $this->winning_numbers = $numbers;
        $this->is_completed = true;
        $this->save();

        // Process tickets
        $this->processTickets();

        return $numbers;
    }

    /**
     * Process tickets after the draw is completed.
     */
    private function processTickets()
    {
        $tickets = $this->tickets()->where('is_processed', false)->get();

        foreach ($tickets as $ticket) {
            $ticket->processResult($this->winning_numbers);
        }
    }
}
