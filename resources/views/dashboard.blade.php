@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-zinc-100">My Bets</h1>
            <p class="text-zinc-500 text-sm mt-1">{{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('bets.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white px-5 py-2.5 rounded-lg font-medium text-sm transition-colors">
            + New Bet
        </a>
    </div>

    <!-- Tabs -->
    <div x-data="{ tab: 'active' }">
        <div class="flex gap-1 bg-zinc-900 border border-zinc-800 rounded-xl p-1 mb-6 w-fit">
            <button @click="tab = 'active'" :class="tab === 'active' ? 'bg-zinc-700 text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Active
                @if($activeBets->count() > 0)
                    <span class="ml-1.5 bg-emerald-700 text-emerald-200 text-xs px-1.5 py-0.5 rounded-full">{{ $activeBets->count() }}</span>
                @endif
            </button>
            <button @click="tab = 'pending'" :class="tab === 'pending' ? 'bg-zinc-700 text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Pending
                @if($pendingBets->count() > 0)
                    <span class="ml-1.5 bg-amber-700 text-amber-200 text-xs px-1.5 py-0.5 rounded-full">{{ $pendingBets->count() }}</span>
                @endif
            </button>
            <button @click="tab = 'settled'" :class="tab === 'settled' ? 'bg-zinc-700 text-zinc-100' : 'text-zinc-500 hover:text-zinc-300'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                History
            </button>
        </div>

        <!-- Active Bets -->
        <div x-show="tab === 'active'" x-cloak>
            @if($activeBets->isEmpty())
                <x-empty-state icon="✅" message="No active bets. Create one!" />
            @else
                <div class="grid gap-4">
                    @foreach($activeBets as $bet)
                        <x-bet-card :bet="$bet" />
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Pending Bets -->
        <div x-show="tab === 'pending'" x-cloak>
            @if($pendingBets->isEmpty())
                <x-empty-state icon="⏳" message="No pending bets." />
            @else
                <div class="grid gap-4">
                    @foreach($pendingBets as $bet)
                        <x-bet-card :bet="$bet" />
                    @endforeach
                </div>
            @endif
        </div>

        <!-- History -->
        <div x-show="tab === 'settled'" x-cloak>
            @if($settledBets->isEmpty())
                <x-empty-state icon="📚" message="No settled bets yet." />
            @else
                <div class="grid gap-4">
                    @foreach($settledBets as $bet)
                        <x-bet-card :bet="$bet" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Telegram Link -->
    @if(!auth()->user()->telegram_chat_id)
    <div class="mt-10 bg-zinc-900 border border-zinc-700 rounded-2xl p-6 flex items-start gap-4">
        <div class="text-3xl">📱</div>
        <div class="flex-1">
            <h3 class="font-semibold text-zinc-100 mb-1">Link your Telegram</h3>
            <p class="text-zinc-500 text-sm mb-3">Get notified when bets are accepted, disputed, or settled.</p>
            <a href="{{ route('profile.telegram-link') }}" class="bg-zinc-700 hover:bg-zinc-600 text-zinc-100 text-sm px-4 py-2 rounded-lg inline-block transition-colors">
                🔗 Link Telegram Account
            </a>
        </div>
    </div>
    @else
    <div class="mt-10 bg-zinc-900 border border-zinc-700 rounded-2xl p-6 flex items-start gap-4">
        <div class="text-3xl">✅</div>
        <div>
            <h3 class="font-semibold text-zinc-100 mb-1">Telegram Connected</h3>
            <p class="text-zinc-500 text-sm">You'll receive notifications for bet updates.</p>
        </div>
    </div>
    @endif
</div>
@endsection
