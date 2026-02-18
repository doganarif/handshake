@extends('layouts.app')
@section('title', 'Create a Bet')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <a href="{{ route('dashboard') }}" class="text-zinc-500 hover:text-zinc-300 text-sm flex items-center gap-1 mb-4 transition-colors">
            ← Back to Dashboard
        </a>
        <h1 class="text-2xl font-bold text-zinc-100">Create a Bet</h1>
        <p class="text-zinc-500 text-sm mt-1">All fields are permanent — they cannot be changed after creation.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-900/50 border border-red-700 rounded-xl p-4 mb-6">
            <ul class="text-red-300 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('bets.store') }}" class="space-y-6">
        @csrf

        <!-- Title -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Bet Title *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                placeholder="e.g. Arsenal will finish top 4 this season"
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Description <span class="text-zinc-600">(optional)</span></label>
            <textarea name="description" rows="2"
                placeholder="Any additional context..."
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors resize-none">{{ old('description') }}</textarea>
        </div>

        <!-- Conditions -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Conditions *</label>
            <textarea name="conditions" rows="3" required
                placeholder="What exactly counts as a win? What counts as a loss? Be specific."
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors resize-none">{{ old('conditions') }}</textarea>
            <p class="text-zinc-600 text-xs mt-1">These terms are final. Be precise.</p>
        </div>

        <!-- Amount -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Stake / Amount *</label>
            <input type="text" name="amount" value="{{ old('amount') }}" required
                placeholder="e.g. $50, a beer, dinner at Nobu"
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
        </div>

        <!-- Referee -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Referee *</label>
            <input type="text" name="referee_name" value="{{ old('referee_name') }}" required
                placeholder="Name of the person who will decide the outcome"
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
            <p class="text-zinc-600 text-xs mt-1">Can be you, your opponent, or a trusted third party.</p>
        </div>

        <!-- Opponent Email -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Opponent's Email *</label>
            <input type="email" name="opponent_email" value="{{ old('opponent_email') }}" required
                placeholder="opponent@example.com"
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
            <p class="text-zinc-600 text-xs mt-1">They'll receive an email to accept or decline.</p>
        </div>

        <!-- Expiry -->
        <div>
            <label class="block text-sm font-medium text-zinc-300 mb-2">Expiry Date <span class="text-zinc-600">(optional)</span></label>
            <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"
                class="w-full bg-zinc-900 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
            <p class="text-zinc-600 text-xs mt-1">Bet auto-expires if not settled by this date.</p>
        </div>

        <!-- Immutability Warning -->
        <div class="bg-amber-900/20 border border-amber-700/40 rounded-xl p-4">
            <div class="flex gap-3 items-start">
                <span class="text-amber-400 text-lg">⚠️</span>
                <div>
                    <p class="text-amber-300 text-sm font-medium">Terms are permanent</p>
                    <p class="text-amber-600 text-xs mt-1">Once created, this bet cannot be edited. A SHA-256 integrity hash will be generated to verify the bet's authenticity.</p>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-4 rounded-xl transition-colors text-lg">
            🤝 Create & Send Invite
        </button>
    </form>
</div>
@endsection
