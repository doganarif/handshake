@props(['bet'])

@php
    $statusClasses = match($bet->status) {
        'pending' => 'border-amber-700/40 bg-amber-900/5',
        'active' => 'border-emerald-700/40 bg-emerald-900/5',
        'disputed' => 'border-red-700/40 bg-red-900/5',
        'settled' => 'border-blue-700/30 bg-blue-900/5',
        'expired' => 'border-zinc-800',
        default => 'border-zinc-800',
    };
    $statusBadge = match($bet->status) {
        'pending' => 'bg-amber-900/50 text-amber-300 border-amber-700',
        'active' => 'bg-emerald-900/50 text-emerald-300 border-emerald-700',
        'disputed' => 'bg-red-900/50 text-red-300 border-red-700',
        'settled' => 'bg-blue-900/50 text-blue-300 border-blue-700',
        'expired' => 'bg-zinc-800 text-zinc-500 border-zinc-700',
        default => 'bg-zinc-800 text-zinc-500 border-zinc-700',
    };
@endphp

<a href="{{ route('bets.show', $bet) }}" class="block">
    <div class="border {{ $statusClasses }} rounded-xl p-5 hover:border-zinc-600 transition-colors group">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-semibold text-zinc-100 truncate group-hover:text-white">{{ $bet->title }}</h3>
                </div>
                <div class="flex items-center gap-3 text-xs text-zinc-500">
                    <span>💰 {{ $bet->amount }}</span>
                    <span>·</span>
                    <span>vs {{ $bet->opponent?->name ?? $bet->opponent_email }}</span>
                    @if($bet->expires_at)
                        <span>·</span>
                        <span>⏳ {{ $bet->expires_at->diffForHumans() }}</span>
                    @endif
                </div>
                @if($bet->status === 'settled' && !$bet->is_draw && $bet->winner)
                    <div class="mt-1.5 text-xs text-yellow-500">🏆 {{ $bet->winner->name }} won</div>
                @elseif($bet->status === 'settled' && $bet->is_draw)
                    <div class="mt-1.5 text-xs text-blue-400">🤝 Draw</div>
                @endif
            </div>
            <span class="border text-xs px-2.5 py-1 rounded-full font-medium shrink-0 {{ $statusBadge }}">
                {{ $bet->statusLabel }}
            </span>
        </div>
    </div>
</a>
