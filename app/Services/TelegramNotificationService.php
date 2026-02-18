<?php

namespace App\Services;

use App\Models\Bet;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class TelegramNotificationService
{
    protected function send($chatId, $message)
    {
        if (!config('telegram.bots.mybot.token') || !$chatId) return;

        try {
            \Telegram\Bot\Laravel\Facades\Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);
        } catch (\Exception $e) {
            Log::warning('Telegram notification failed: ' . $e->getMessage());
        }
    }

    public function notifyBetAccepted(Bet $bet)
    {
        $bet->load(['creator', 'opponent']);
        $url = config('app.url') . '/bets/' . $bet->id;

        if ($bet->creator?->telegram_chat_id) {
            $this->send(
                $bet->creator->telegram_chat_id,
                "✅ *Bet Accepted!*\n\n🤝 _{$bet->title}_\n👤 {$bet->opponent?->name} has accepted your bet!\n\n[View Bet]({$url})"
            );
        }
    }

    public function notifyBetDisputed(Bet $bet)
    {
        $bet->load(['creator', 'opponent']);
        $url = config('app.url') . '/bets/' . $bet->id;
        $msg = "⚠️ *Bet Called for Settlement!*\n\n🤝 _{$bet->title}_\n\nBoth parties have called the bet. Time to settle!\n\n[Settle Now]({$url})";

        if ($bet->creator?->telegram_chat_id) {
            $this->send($bet->creator->telegram_chat_id, $msg);
        }
        if ($bet->opponent?->telegram_chat_id) {
            $this->send($bet->opponent->telegram_chat_id, $msg);
        }
    }

    public function notifyBetSettled(Bet $bet)
    {
        $bet->load(['creator', 'opponent', 'winner']);
        $url = config('app.url') . '/bets/' . $bet->id;

        $result = $bet->is_draw ? "It's a draw! 🤝" : "🏆 Winner: *{$bet->winner?->name}*";
        $msg = "🏆 *Bet Settled!*\n\n🤝 _{$bet->title}_\n{$result}\n\n[View Result]({$url})";

        if ($bet->creator?->telegram_chat_id) {
            $this->send($bet->creator->telegram_chat_id, $msg);
        }
        if ($bet->opponent?->telegram_chat_id) {
            $this->send($bet->opponent->telegram_chat_id, $msg);
        }
    }

    public function notifyNewInvite(Bet $bet)
    {
        $bet->load(['opponent']);
        if ($bet->opponent?->telegram_chat_id) {
            $url = config('app.url') . '/bets/' . $bet->id;
            $this->send(
                $bet->opponent->telegram_chat_id,
                "🤝 *New Bet Invite!*\n\n_{$bet->title}_\n💰 {$bet->amount}\n\n[View & Accept]({$url})"
            );
        }
    }
}
