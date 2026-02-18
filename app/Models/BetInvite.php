<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BetInvite extends Model
{
    use HasFactory;

    protected $fillable = [
        'bet_id',
        'email',
        'token',
        'accepted_at',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];

    public function bet()
    {
        return $this->belongsTo(Bet::class);
    }
}
