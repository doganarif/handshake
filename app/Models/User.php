<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'telegram_chat_id',
        'telegram_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function betsCreated()
    {
        return $this->hasMany(Bet::class, 'creator_id');
    }

    public function betsAsOpponent()
    {
        return $this->hasMany(Bet::class, 'opponent_id');
    }

    public function allBets()
    {
        return Bet::where('creator_id', $this->id)
            ->orWhere('opponent_id', $this->id);
    }
}
