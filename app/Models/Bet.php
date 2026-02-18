<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bet extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'opponent_id',
        'title',
        'description',
        'conditions',
        'amount',
        'referee_name',
        'opponent_email',
        'expires_at',
        'status',
        'integrity_hash',
        'winner_id',
        'is_draw',
        'settled_at',
        'settled_by',
        'settlement_notes',
        'creator_called',
        'opponent_called',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'settled_at' => 'datetime',
        'is_draw' => 'boolean',
        'creator_called' => 'boolean',
        'opponent_called' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function opponent()
    {
        return $this->belongsTo(User::class, 'opponent_id');
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function invite()
    {
        return $this->hasOne(BetInvite::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'amber',
            'active' => 'emerald',
            'disputed' => 'red',
            'settled' => 'blue',
            'expired' => 'zinc',
            default => 'zinc',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => '⏳ Pending',
            'active' => '✅ Active',
            'disputed' => '⚠️ Disputed',
            'settled' => '🏆 Settled',
            'expired' => '💀 Expired',
            default => $this->status,
        };
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast() && $this->status === 'active';
    }

    public function canBeCalledBy(User $user): bool
    {
        return $this->status === 'active' &&
            ($user->id === $this->creator_id || $user->id === $this->opponent_id);
    }

    public function canBeSettledBy(User $user): bool
    {
        // Referee can settle - check by name match if they are one of the participants
        // or allow creator/opponent to settle if they are the named referee
        if ($this->status !== 'active' && $this->status !== 'disputed') {
            return false;
        }

        // If referee_name matches a participant's name
        if ($user->id === $this->creator_id && strtolower($user->name) === strtolower($this->referee_name)) {
            return true;
        }
        if ($user->id === $this->opponent_id && strtolower($user->name) === strtolower($this->referee_name)) {
            return true;
        }

        // Allow any participant to settle for MVP (they can declare result)
        return $user->id === $this->creator_id || $user->id === $this->opponent_id;
    }

    public function generateIntegrityHash(): string
    {
        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'conditions' => $this->conditions,
            'amount' => $this->amount,
            'referee_name' => $this->referee_name,
            'expires_at' => $this->expires_at?->toISOString(),
            'creator_id' => $this->creator_id,
            'opponent_email' => $this->opponent_email,
            'created_at' => $this->created_at?->toISOString(),
        ];

        return hash('sha256', json_encode($data));
    }
}
