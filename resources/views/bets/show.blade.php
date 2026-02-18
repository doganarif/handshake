@extends('layouts.app')
@section('title', $bet->title)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Back -->
    @auth
    <a href="{{ route('dashboard') }}" class="text-zinc-500 hover:text-zinc-300 text-sm flex items-center gap-1 mb-6 transition-colors">
        ← Dashboard
    </a>
    @endauth

    <!-- Status Badge -->
    <div class="flex items-center gap-3 mb-6">
        @php
            $statusClasses = match($bet->status) {
                'pending' => 'bg-amber-900/40 border-amber-700 text-amber-300',
                'active' => 'bg-emerald-900/40 border-emerald-700 text-emerald-300',
                'disputed' => 'bg-red-900/40 border-red-700 text-red-300',
                'settled' => 'bg-blue-900/40 border-blue-700 text-blue-300',
                'expired' => 'bg-zinc-800 border-zinc-700 text-zinc-500',
                default => 'bg-zinc-800 border-zinc-700 text-zinc-500',
            };
        @endphp
        <span class="border text-sm px-3 py-1 rounded-full font-medium {{ $statusClasses }}">
            {{ $bet->statusLabel }}
        </span>
        <span class="text-zinc-600 text-sm">Bet #{{ $bet->id }}</span>
    </div>

    <!-- Main Card -->
    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden mb-6">
        <!-- Header -->
        <div class="p-6 border-b border-zinc-800">
            <h1 class="text-2xl font-bold text-zinc-100 mb-3">{{ $bet->title }}</h1>
            @if($bet->description)
                <p class="text-zinc-400 text-sm">{{ $bet->description }}</p>
            @endif
        </div>

        <!-- Details Grid -->
        <div class="grid sm:grid-cols-2 gap-0">
            <div class="p-6 border-b sm:border-b-0 sm:border-r border-zinc-800">
                <div class="text-xs text-zinc-600 uppercase tracking-wider mb-2">Conditions</div>
                <p class="text-zinc-300 text-sm leading-relaxed">{{ $bet->conditions }}</p>
            </div>
            <div class="p-6 border-b border-zinc-800 sm:border-b-0">
                <div class="space-y-3">
                    <div>
                        <div class="text-xs text-zinc-600 uppercase tracking-wider mb-1">Stake</div>
                        <div class="text-zinc-100 font-semibold text-lg">{{ $bet->amount }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-zinc-600 uppercase tracking-wider mb-1">Referee</div>
                        <div class="text-zinc-300">{{ $bet->referee_name }}</div>
                    </div>
                    @if($bet->expires_at)
                    <div>
                        <div class="text-xs text-zinc-600 uppercase tracking-wider mb-1">Expires</div>
                        <div class="text-zinc-300 text-sm">{{ $bet->expires_at->format('M j, Y H:i') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Participants -->
        <div class="p-6 border-t border-zinc-800">
            <div class="text-xs text-zinc-600 uppercase tracking-wider mb-4">Participants</div>
            <div class="flex items-center gap-6">
                <!-- Creator -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-emerald-900 rounded-full flex items-center justify-center text-emerald-400 font-bold text-sm">
                        {{ substr($bet->creator->name ?? '?', 0, 1) }}
                    </div>
                    <div>
                        <div class="text-zinc-200 text-sm font-medium">{{ $bet->creator->name ?? 'Unknown' }}</div>
                        <div class="text-zinc-600 text-xs">Creator</div>
                    </div>
                </div>

                <div class="text-zinc-700 text-xl">VS</div>

                <!-- Opponent -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-zinc-800 rounded-full flex items-center justify-center text-zinc-400 font-bold text-sm">
                        {{ substr($bet->opponent?->name ?? $bet->opponent_email, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-zinc-200 text-sm font-medium">
                            {{ $bet->opponent?->name ?? $bet->opponent_email }}
                        </div>
                        <div class="text-zinc-600 text-xs">
                            @if($bet->status === 'pending') Awaiting accept @else Opponent @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settlement Result -->
        @if($bet->status === 'settled')
        <div class="p-6 border-t border-zinc-800 bg-blue-900/10">
            <div class="text-xs text-zinc-600 uppercase tracking-wider mb-3">Result</div>
            @if($bet->is_draw)
                <div class="text-2xl font-bold text-blue-300">🤝 Draw!</div>
            @elseif($bet->winner)
                <div class="text-2xl font-bold text-yellow-300">🏆 {{ $bet->winner->name }} wins!</div>
            @endif
            @if($bet->settlement_notes)
                <p class="text-zinc-400 text-sm mt-2">{{ $bet->settlement_notes }}</p>
            @endif
            <p class="text-zinc-600 text-xs mt-2">Settled by {{ $bet->settled_by }} on {{ $bet->settled_at?->format('M j, Y') }}</p>
        </div>
        @endif
    </div>

    <!-- Actions -->
    @auth
    @php $authUser = auth()->user(); @endphp

    <div class="space-y-3">
        <!-- Accept / Decline (opponent, pending) -->
        @if($bet->status === 'pending' && (strtolower($authUser->email) === strtolower($bet->opponent_email) || $authUser->id === $bet->opponent_id))
        <div class="flex gap-3">
            <form method="POST" action="{{ route('bets.accept', $bet) }}" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white py-3 rounded-xl font-medium transition-colors">
                    ✅ Accept Bet
                </button>
            </form>
            <form method="POST" action="{{ route('bets.decline', $bet) }}" class="flex-1">
                @csrf
                <button type="submit" class="w-full bg-zinc-800 hover:bg-zinc-700 text-zinc-300 py-3 rounded-xl font-medium transition-colors">
                    ❌ Decline
                </button>
            </form>
        </div>
        @endif

        <!-- Call the bet -->
        @if($bet->canBeCalledBy($authUser))
            @php
                $alreadyCalled = ($authUser->id === $bet->creator_id && $bet->creator_called) || ($authUser->id === $bet->opponent_id && $bet->opponent_called);
            @endphp
            @if(!$alreadyCalled)
            <form method="POST" action="{{ route('bets.call', $bet) }}">
                @csrf
                <button type="submit" class="w-full bg-amber-700 hover:bg-amber-600 text-white py-3 rounded-xl font-medium transition-colors">
                    📢 Call the Bet (Request Settlement)
                </button>
            </form>
            @else
            <div class="bg-amber-900/20 border border-amber-700/40 rounded-xl p-4 text-amber-400 text-sm text-center">
                ⏳ You've called the bet. Waiting for the other party and referee.
            </div>
            @endif
        @endif

        <!-- Settle -->
        @if($bet->canBeSettledBy($authUser) && in_array($bet->status, ['active', 'disputed']))
        <div x-data="{ open: false }">
            <button @click="open = !open" class="w-full bg-blue-700 hover:bg-blue-600 text-white py-3 rounded-xl font-medium transition-colors">
                ⚖️ Settle This Bet
            </button>
            <div x-show="open" x-cloak class="mt-3 bg-zinc-900 border border-zinc-700 rounded-xl p-5">
                <form method="POST" action="{{ route('bets.settle', $bet) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-3">Who wins?</label>
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg cursor-pointer hover:bg-zinc-750">
                                <input type="radio" name="result" value="creator" required class="text-emerald-500">
                                <span class="text-zinc-200">{{ $bet->creator->name }} (Creator)</span>
                            </label>
                            @if($bet->opponent)
                            <label class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg cursor-pointer hover:bg-zinc-750">
                                <input type="radio" name="result" value="opponent" class="text-emerald-500">
                                <span class="text-zinc-200">{{ $bet->opponent->name }} (Opponent)</span>
                            </label>
                            @endif
                            <label class="flex items-center gap-3 p-3 bg-zinc-800 rounded-lg cursor-pointer hover:bg-zinc-750">
                                <input type="radio" name="result" value="draw" class="text-emerald-500">
                                <span class="text-zinc-200">🤝 Draw / No winner</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-300 mb-2">Settlement Notes <span class="text-zinc-600">(optional)</span></label>
                        <textarea name="notes" rows="2" placeholder="Explain the decision..."
                            class="w-full bg-zinc-800 border border-zinc-700 rounded-lg px-3 py-2 text-zinc-100 placeholder-zinc-600 text-sm focus:outline-none focus:border-blue-500 resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-700 hover:bg-blue-600 text-white py-2.5 rounded-lg font-medium transition-colors">
                        Confirm Settlement
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
    @endauth

    <!-- Integrity Hash -->
    <div class="mt-8 bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
        <div class="flex items-start gap-3">
            <span class="text-2xl">🔒</span>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-semibold text-zinc-300 text-sm">Integrity Fingerprint</h3>
                    <span class="text-xs text-zinc-600">SHA-256</span>
                </div>
                <div class="font-mono text-xs text-zinc-500 break-all bg-zinc-950 rounded-lg p-3 border border-zinc-800">
                    {{ $bet->integrity_hash ?? 'Generating...' }}
                </div>
                <p class="text-zinc-600 text-xs mt-2">
                    This hash was generated at creation. If any bet field had been changed, this hash would be different.
                    <a href="https://emn178.github.io/online-tools/sha256.html" target="_blank" class="text-zinc-500 hover:text-zinc-300 underline">Verify externally →</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Metadata -->
    <div class="mt-4 text-center text-zinc-700 text-xs">
        Created {{ $bet->created_at->diffForHumans() }} · Bet #{{ $bet->id }}
    </div>
</div>
@endsection
