<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #09090b; color: #e4e4e7; margin: 0; padding: 20px; }
        .container { max-width: 560px; margin: 0 auto; }
        .card { background: #18181b; border: 1px solid #3f3f46; border-radius: 16px; padding: 32px; }
        .logo { font-size: 32px; margin-bottom: 8px; }
        h1 { font-size: 22px; color: #f4f4f5; margin: 0 0 8px; }
        p { color: #a1a1aa; line-height: 1.6; margin: 0 0 16px; }
        .result { font-size: 24px; font-weight: 800; color: #f4f4f5; margin: 16px 0; }
        .btn { display: inline-block; background: #1d4ed8; color: white; text-decoration: none; padding: 14px 28px; border-radius: 10px; font-weight: 600; font-size: 15px; margin: 20px 0; }
        .footer { color: #52525b; font-size: 12px; text-align: center; margin-top: 24px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="logo">🏆</div>
        <h1>Bet Settled: {{ $bet->title }}</h1>
        <p>Hi {{ $recipient->name }}, the bet has been officially settled.</p>

        @if($bet->is_draw)
            <div class="result">🤝 It's a draw!</div>
        @elseif($bet->winner)
            @if($bet->winner->id === $recipient->id)
                <div class="result" style="color:#fbbf24">🏆 You won!</div>
            @else
                <div class="result" style="color:#ef4444">{{ $bet->winner->name }} won this one.</div>
            @endif
        @endif

        @if($bet->settlement_notes)
            <p>{{ $bet->settlement_notes }}</p>
        @endif

        <p style="font-size:13px; color:#71717a">Settled by {{ $bet->settled_by }} on {{ $bet->settled_at?->format('M j, Y') }}</p>

        <a href="{{ url('/bets/' . $bet->id) }}" class="btn">View Bet Details →</a>
    </div>
    <div class="footer">Handshake — bets.arif.sh</div>
</div>
</body>
</html>
