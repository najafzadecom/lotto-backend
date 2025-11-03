<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'balance',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'balance' => 'decimal:2',
    ];

    /**
     * Get the tickets for the user.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get the transactions for the user.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Add funds to the user's balance.
     */
    public function addFunds($amount)
    {
        $this->balance += $amount;
        $this->save();

        // Create transaction record
        $this->transactions()->create([
            'type' => 'deposit',
            'amount' => $amount,
            'description' => 'Balans artırma',
        ]);

        return $this->balance;
    }

    /**
     * Deduct funds from the user's balance.
     */
    public function deductFunds($amount, $description, $ticketId = null)
    {
        if ($this->balance < $amount) {
            return false;
        }

        $this->balance -= $amount;
        $this->save();

        // Create a transaction record
        $this->transactions()->create([
            'type' => 'purchase',
            'amount' => -$amount,
            'description' => $description,
            'ticket_id' => $ticketId,
        ]);

        return $this->balance;
    }

    /**
     * Add winnings to the user's balance.
     */
    public function addWinnings($amount, $description, $ticketId)
    {
        $this->balance += $amount;
        $this->save();

        // Create transaction record
        $this->transactions()->create([
            'type' => 'win',
            'amount' => $amount,
            'description' => $description,
            'ticket_id' => $ticketId,
        ]);

        return $this->balance;
    }
}
