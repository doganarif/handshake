<?php

namespace App\Http\Controllers;

use App\Models\Bet;
use App\Models\BetInvite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\BetInviteMail;
use App\Mail\BetSettledMail;
use App\Services\TelegramNotificationService;

class BetController extends Controller
{
    public function index()
    {
        $totalBets = Bet::count();
        $activeBets = Bet::where('status', 'active')->count();
        $settledBets = Bet::where('status', 'settled')->count();
        
        return view('landing', compact('totalBets', 'activeBets', 'settledBets'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        $activeBets = Bet::where(function($q) use ($user) {
            $q->where('creator_id', $user->id)->orWhere('opponent_id', $user->id);
        })->whereIn('status', ['active', 'disputed'])->latest()->get();
        
        $pendingBets = Bet::where(function($q) use ($user) {
            $q->where('creator_id', $user->id)->orWhere('opponent_id', $user->id);
        })->where('status', 'pending')->latest()->get();
        
        $settledBets = Bet::where(function($q) use ($user) {
            $q->where('creator_id', $user->id)->orWhere('opponent_id', $user->id);
        })->whereIn('status', ['settled', 'expired'])->latest()->get();
        
        return view('dashboard', compact('activeBets', 'pendingBets', 'settledBets'));
    }

    public function create()
    {
        return view('bets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'conditions' => 'required|string',
            'amount' => 'required|string|max:100',
            'referee_name' => 'required|string|max:100',
            'opponent_email' => 'required|email',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $user = Auth::user();

        if (strtolower($request->opponent_email) === strtolower($user->email)) {
            return back()->withErrors(['opponent_email' => 'You cannot bet against yourself.'])->withInput();
        }

        // Check if opponent already has an account
        $opponent = User::where('email', $request->opponent_email)->first();

        $bet = new Bet();
        $bet->creator_id = $user->id;
        $bet->opponent_id = $opponent?->id;
        $bet->title = $request->title;
        $bet->description = $request->description;
        $bet->conditions = $request->conditions;
        $bet->amount = $request->amount;
        $bet->referee_name = $request->referee_name;
        $bet->opponent_email = $request->opponent_email;
        $bet->expires_at = $request->expires_at;
        $bet->status = 'pending';
        $bet->save();

        // Generate integrity hash after save (so we have created_at)
        $bet->refresh();
        $bet->integrity_hash = $bet->generateIntegrityHash();
        $bet->save();

        // Create invite token
        $invite = BetInvite::create([
            'bet_id' => $bet->id,
            'email' => $request->opponent_email,
            'token' => Str::random(64),
        ]);

        // Send invite email
        try {
            Mail::to($request->opponent_email)->send(new BetInviteMail($bet, $invite));
        } catch (\Exception $e) {
            // Log but don't fail
            \Log::warning('Failed to send bet invite email: ' . $e->getMessage());
        }

        return redirect()->route('bets.show', $bet)->with('success', 'Bet created! Invite sent to ' . $request->opponent_email);
    }

    public function show(Bet $bet)
    {
        $bet->load(['creator', 'opponent', 'winner', 'invite']);
        
        // Check expiry
        if ($bet->isExpired()) {
            $bet->update(['status' => 'expired']);
        }
        
        $user = Auth::user();
        
        return view('bets.show', compact('bet', 'user'));
    }

    public function accept(Request $request, Bet $bet)
    {
        $user = Auth::user();
        
        if ($bet->status !== 'pending') {
            return back()->with('error', 'This bet is no longer pending.');
        }

        if (strtolower($user->email) !== strtolower($bet->opponent_email) && $bet->opponent_id !== $user->id) {
            return back()->with('error', 'You are not the invited opponent for this bet.');
        }

        $bet->update([
            'status' => 'active',
            'opponent_id' => $user->id,
        ]);

        // Mark invite as accepted
        $bet->invite?->update(['accepted_at' => now()]);

        // Notify creator via Telegram
        app(TelegramNotificationService::class)->notifyBetAccepted($bet);

        return redirect()->route('bets.show', $bet)->with('success', 'Bet accepted! It\'s on! 🤝');
    }

    public function decline(Request $request, Bet $bet)
    {
        $user = Auth::user();
        
        if ($bet->status !== 'pending') {
            return back()->with('error', 'This bet is no longer pending.');
        }

        if (strtolower($user->email) !== strtolower($bet->opponent_email) && $bet->opponent_id !== $user->id) {
            return back()->with('error', 'You are not the invited opponent for this bet.');
        }

        $bet->update(['status' => 'expired']);

        return redirect()->route('dashboard')->with('info', 'Bet declined.');
    }

    public function call(Request $request, Bet $bet)
    {
        $user = Auth::user();

        if (!$bet->canBeCalledBy($user)) {
            return back()->with('error', 'You cannot call this bet.');
        }

        if ($user->id === $bet->creator_id) {
            $bet->update(['creator_called' => true]);
        } else {
            $bet->update(['opponent_called' => true]);
        }

        $bet->refresh();

        // If both called, mark disputed
        if ($bet->creator_called && $bet->opponent_called) {
            $bet->update(['status' => 'disputed']);
            app(TelegramNotificationService::class)->notifyBetDisputed($bet);
        }

        return redirect()->route('bets.show', $bet)->with('success', 'You\'ve called the bet. Waiting for the referee to settle.');
    }

    public function settle(Request $request, Bet $bet)
    {
        $request->validate([
            'result' => 'required|in:creator,opponent,draw',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        if (!$bet->canBeSettledBy($user)) {
            return back()->with('error', 'You cannot settle this bet.');
        }

        $winnerId = null;
        $isDraw = false;

        if ($request->result === 'creator') {
            $winnerId = $bet->creator_id;
        } elseif ($request->result === 'opponent') {
            $winnerId = $bet->opponent_id;
        } else {
            $isDraw = true;
        }

        $bet->update([
            'status' => 'settled',
            'winner_id' => $winnerId,
            'is_draw' => $isDraw,
            'settled_at' => now(),
            'settled_by' => $user->name,
            'settlement_notes' => $request->notes,
        ]);

        // Notify both parties
        app(TelegramNotificationService::class)->notifyBetSettled($bet);

        try {
            if ($bet->creator) {
                Mail::to($bet->creator->email)->send(new BetSettledMail($bet, $bet->creator));
            }
            if ($bet->opponent) {
                Mail::to($bet->opponent->email)->send(new BetSettledMail($bet, $bet->opponent));
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to send settlement email: ' . $e->getMessage());
        }

        return redirect()->route('bets.show', $bet)->with('success', 'Bet settled! 🏆');
    }

    public function acceptInvite(string $token)
    {
        $invite = BetInvite::where('token', $token)->firstOrFail();
        
        if ($invite->accepted_at) {
            return redirect()->route('bets.show', $invite->bet_id)->with('info', 'This invite has already been accepted.');
        }

        $bet = $invite->bet;
        
        if ($bet->status !== 'pending') {
            return redirect()->route('bets.show', $bet)->with('error', 'This bet is no longer pending.');
        }

        // Store invite token in session, redirect to login/register
        session(['invite_token' => $token, 'invite_email' => $invite->email]);

        if (Auth::check()) {
            return $this->accept(request(), $bet);
        }

        return redirect()->route('login')->with('info', 'Please log in or register to accept this bet invite.');
    }
}
