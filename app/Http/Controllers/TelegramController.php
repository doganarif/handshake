<?php

namespace App\Http\Controllers;

use App\Models\Bet;
use App\Models\BetInvite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramController extends Controller
{
    public function webhook(Request $request)
    {
        try {
            $update = Telegram::commandsHandler(true);
            $this->handleUpdate($update);
        } catch (\Exception $e) {
            \Log::error('Telegram webhook error: ' . $e->getMessage());
        }

        return response()->json(['ok' => true]);
    }

    protected function handleUpdate($update)
    {
        if (!$update) return;

        $message = $update->getMessage();
        if (!$message) return;

        $chatId = $message->getChat()->getId();
        $text = trim($message->getText() ?? '');

        // Check conversation state
        $state = Cache::get("tg_state_{$chatId}");

        if ($state) {
            $this->handleConversation($chatId, $text, $state);
            return;
        }

        // Handle commands
        if (str_starts_with($text, '/start')) {
            $this->handleStart($chatId, $text);
        } elseif ($text === '/mybets') {
            $this->handleMyBets($chatId);
        } elseif ($text === '/newbet') {
            $this->handleNewBetStart($chatId);
        } else {
            $this->sendMessage($chatId, "Unknown command. Use /start, /mybets, or /newbet.");
        }
    }

    protected function handleStart($chatId, $text)
    {
        // /start TOKEN
        $parts = explode(' ', $text, 2);
        $token = $parts[1] ?? null;

        if ($token) {
            $user = User::where('telegram_token', $token)->first();
            if ($user) {
                $user->update(['telegram_chat_id' => $chatId, 'telegram_token' => null]);
                $this->sendMessage($chatId, "✅ Your Telegram account is now linked to *{$user->name}* on Handshake!\n\nUse /mybets to see your bets or /newbet to create one.");
            } else {
                $this->sendMessage($chatId, "❌ Invalid or expired link token. Please generate a new one from the website.");
            }
        } else {
            $this->sendMessage($chatId, "🤝 *Welcome to Handshake!*\n\nTo link your account, go to your profile on the website and click 'Link Telegram'.\n\nCommands:\n/newbet - Create a new bet\n/mybets - See your active bets");
        }
    }

    protected function handleMyBets($chatId)
    {
        $user = User::where('telegram_chat_id', $chatId)->first();
        if (!$user) {
            $this->sendMessage($chatId, "❌ You need to link your Telegram account first. Visit the website and go to your profile.");
            return;
        }

        $bets = Bet::where(function($q) use ($user) {
            $q->where('creator_id', $user->id)->orWhere('opponent_id', $user->id);
        })->whereIn('status', ['pending', 'active', 'disputed'])->latest()->take(10)->get();

        if ($bets->isEmpty()) {
            $this->sendMessage($chatId, "📭 You have no active bets.\n\nUse /newbet to create one!");
            return;
        }

        $msg = "🤝 *Your Active Bets:*\n\n";
        foreach ($bets as $bet) {
            $statusEmoji = match($bet->status) {
                'pending' => '⏳',
                'active' => '✅',
                'disputed' => '⚠️',
                default => '❓'
            };
            $url = config('app.url') . '/bets/' . $bet->id;
            $msg .= "{$statusEmoji} [{$bet->title}]({$url})\n";
            $msg .= "   💰 {$bet->amount} | 👤 vs {$bet->opponent_email}\n\n";
        }

        $this->sendMessage($chatId, $msg);
    }

    protected function handleNewBetStart($chatId)
    {
        $user = User::where('telegram_chat_id', $chatId)->first();
        if (!$user) {
            $this->sendMessage($chatId, "❌ You need to link your Telegram account first. Visit the website and go to your profile.");
            return;
        }

        Cache::put("tg_state_{$chatId}", [
            'step' => 'title',
            'user_id' => $user->id,
            'data' => [],
        ], now()->addHours(1));

        $this->sendMessage($chatId, "🤝 *Let's create a new bet!*\n\nWhat's the *title* of your bet?\n_(e.g. 'Arsenal will beat Chelsea')_");
    }

    protected function handleConversation($chatId, $text, $state)
    {
        $step = $state['step'];
        $data = $state['data'];

        if ($text === '/cancel') {
            Cache::forget("tg_state_{$chatId}");
            $this->sendMessage($chatId, "❌ Bet creation cancelled.");
            return;
        }

        switch ($step) {
            case 'title':
                $data['title'] = $text;
                $state['step'] = 'conditions';
                $state['data'] = $data;
                Cache::put("tg_state_{$chatId}", $state, now()->addHours(1));
                $this->sendMessage($chatId, "✅ Title: _{$text}_\n\nNow, what are the *conditions*? (What counts as a win/loss?)");
                break;

            case 'conditions':
                $data['conditions'] = $text;
                $state['step'] = 'amount';
                $state['data'] = $data;
                Cache::put("tg_state_{$chatId}", $state, now()->addHours(1));
                $this->sendMessage($chatId, "✅ Conditions set.\n\nWhat's the *stake/amount*?\n_(e.g. '\$50', 'a beer', 'dinner')_");
                break;

            case 'amount':
                $data['amount'] = $text;
                $state['step'] = 'referee';
                $state['data'] = $data;
                Cache::put("tg_state_{$chatId}", $state, now()->addHours(1));
                $this->sendMessage($chatId, "✅ Stake: _{$text}_\n\nWho is the *referee*? (Name of person who will decide the outcome)");
                break;

            case 'referee':
                $data['referee_name'] = $text;
                $state['step'] = 'opponent_email';
                $state['data'] = $data;
                Cache::put("tg_state_{$chatId}", $state, now()->addHours(1));
                $this->sendMessage($chatId, "✅ Referee: _{$text}_\n\nWhat's the *opponent's email address*?");
                break;

            case 'opponent_email':
                if (!filter_var($text, FILTER_VALIDATE_EMAIL)) {
                    $this->sendMessage($chatId, "❌ That doesn't look like a valid email. Please enter a valid email address.");
                    return;
                }
                $data['opponent_email'] = $text;
                $state['step'] = 'expiry';
                $state['data'] = $data;
                Cache::put("tg_state_{$chatId}", $state, now()->addHours(1));
                $this->sendMessage($chatId, "✅ Opponent: _{$text}_\n\n*Expiry date?* (Optional - type 'none' to skip)\n_(e.g. '2025-12-31')_");
                break;

            case 'expiry':
                $expiresAt = null;
                if (strtolower($text) !== 'none') {
                    try {
                        $expiresAt = \Carbon\Carbon::parse($text);
                        if ($expiresAt->isPast()) {
                            $this->sendMessage($chatId, "❌ Expiry date must be in the future. Try again or type 'none'.");
                            return;
                        }
                    } catch (\Exception $e) {
                        $this->sendMessage($chatId, "❌ Invalid date format. Try 'YYYY-MM-DD' or type 'none'.");
                        return;
                    }
                }
                $data['expires_at'] = $expiresAt?->toDateTimeString();
                
                // Create the bet
                Cache::forget("tg_state_{$chatId}");
                $this->createBetFromTelegram($chatId, $state['user_id'], $data);
                break;
        }
    }

    protected function createBetFromTelegram($chatId, $userId, $data)
    {
        $user = User::find($userId);
        if (!$user) return;

        $bet = new Bet();
        $bet->creator_id = $userId;
        $bet->title = $data['title'];
        $bet->conditions = $data['conditions'];
        $bet->amount = $data['amount'];
        $bet->referee_name = $data['referee_name'];
        $bet->opponent_email = $data['opponent_email'];
        $bet->expires_at = $data['expires_at'] ?? null;
        $bet->status = 'pending';

        $opponent = User::where('email', $data['opponent_email'])->first();
        $bet->opponent_id = $opponent?->id;

        $bet->save();
        $bet->refresh();
        $bet->integrity_hash = $bet->generateIntegrityHash();
        $bet->save();

        // Create invite
        $invite = BetInvite::create([
            'bet_id' => $bet->id,
            'email' => $data['opponent_email'],
            'token' => Str::random(64),
        ]);

        $betUrl = config('app.url') . '/bets/' . $bet->id;
        $inviteUrl = config('app.url') . '/bets/invite/' . $invite->token;

        $this->sendMessage($chatId, "✅ *Bet created!*\n\n🤝 _{$bet->title}_\n💰 {$bet->amount}\n👤 vs {$bet->opponent_email}\n\n[View Bet]({$betUrl})\n[Share Invite]({$inviteUrl})");
    }

    protected function sendMessage($chatId, $text)
    {
        try {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'Markdown',
            ]);
        } catch (\Exception $e) {
            \Log::error('Telegram send error: ' . $e->getMessage());
        }
    }
}
