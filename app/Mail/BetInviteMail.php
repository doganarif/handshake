<?php

namespace App\Mail;

use App\Models\Bet;
use App\Models\BetInvite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BetInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Bet $bet,
        public BetInvite $invite
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "🤝 {$this->bet->creator->name} challenged you to a bet!",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.bet-invite',
        );
    }
}
