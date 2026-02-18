@extends('layouts.app')
@section('title', 'Handshake — Friendly Bets, Sealed with a Click')

@section('content')
<!-- Hero -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-16 text-center">
    <div class="inline-flex items-center gap-2 bg-emerald-900/30 border border-emerald-700/50 rounded-full px-4 py-1.5 text-emerald-400 text-sm mb-8">
        <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
        {{ $activeBets }} active bets right now
    </div>
    <h1 class="text-5xl sm:text-6xl font-extrabold text-zinc-100 mb-6 leading-tight">
        Friendly bets,<br>
        <span class="text-emerald-400">sealed on record.</span>
    </h1>
    <p class="text-xl text-zinc-400 max-w-2xl mx-auto mb-10">
        Create tamper-proof bets with friends. Every bet gets a cryptographic fingerprint — no one can change the terms after the fact.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        @auth
            <a href="{{ route('bets.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-8 py-4 rounded-xl text-lg transition-colors shadow-lg shadow-emerald-900/30">
                🤝 Create a Bet
            </a>
            <a href="{{ route('dashboard') }}" class="bg-zinc-800 hover:bg-zinc-700 text-zinc-100 font-semibold px-8 py-4 rounded-xl text-lg transition-colors">
                Go to Dashboard
            </a>
        @else
            <a href="{{ route('register') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold px-8 py-4 rounded-xl text-lg transition-colors shadow-lg shadow-emerald-900/30">
                🤝 Start Betting
            </a>
            <a href="{{ route('login') }}" class="bg-zinc-800 hover:bg-zinc-700 text-zinc-100 font-semibold px-8 py-4 rounded-xl text-lg transition-colors">
                Log In
            </a>
        @endauth
    </div>
</section>

<!-- Stats -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-zinc-100">{{ number_format($totalBets) }}</div>
            <div class="text-zinc-500 text-sm mt-1">Total Bets</div>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-emerald-400">{{ number_format($activeBets) }}</div>
            <div class="text-zinc-500 text-sm mt-1">Active Now</div>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-blue-400">{{ number_format($settledBets) }}</div>
            <div class="text-zinc-500 text-sm mt-1">Settled</div>
        </div>
    </div>
</section>

<!-- How it works -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <h2 class="text-3xl font-bold text-zinc-100 text-center mb-12">How it works</h2>
    <div class="grid sm:grid-cols-3 gap-8">
        <div class="text-center">
            <div class="w-14 h-14 bg-zinc-800 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">✍️</div>
            <h3 class="font-semibold text-zinc-100 mb-2">1. Create the Bet</h3>
            <p class="text-zinc-500 text-sm">Set the terms, stake, referee, and invite your opponent by email.</p>
        </div>
        <div class="text-center">
            <div class="w-14 h-14 bg-zinc-800 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">🔐</div>
            <h3 class="font-semibold text-zinc-100 mb-2">2. Locked & Hashed</h3>
            <p class="text-zinc-500 text-sm">Each bet gets a SHA-256 fingerprint. Terms can never be changed.</p>
        </div>
        <div class="text-center">
            <div class="w-14 h-14 bg-zinc-800 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">🏆</div>
            <h3 class="font-semibold text-zinc-100 mb-2">3. Referee Settles</h3>
            <p class="text-zinc-500 text-sm">When it's done, the referee declares the winner. History preserved forever.</p>
        </div>
    </div>
</section>

<!-- Feature callout -->
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="bg-gradient-to-br from-zinc-900 to-zinc-900/50 border border-zinc-700 rounded-2xl p-8 flex flex-col sm:flex-row gap-6 items-start">
        <div class="text-4xl">🔒</div>
        <div>
            <h3 class="text-xl font-bold text-zinc-100 mb-2">Cryptographic Integrity</h3>
            <p class="text-zinc-400">Every bet stores a SHA-256 hash of all its fields at creation time. This hash is displayed publicly — anyone can verify the bet hasn't been tampered with. No edits, no rewrites, no excuses.</p>
        </div>
    </div>
</section>
@endsection
