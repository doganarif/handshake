<?php

namespace App\Mail;

use App\Models\Bet;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BetSettledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Bet $bet,
        public User $recipient
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "🏆 Bet Settled: {$this->bet->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bet-settled',
        );
    }
}
