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
        .field { background: #09090b; border: 1px solid #27272a; border-radius: 10px; padding: 16px; margin: 8px 0; }
        .field-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a; margin-bottom: 4px; }
        .field-value { color: #e4e4e7; font-size: 14px; }
        .btn { display: inline-block; background: #059669; color: white; text-decoration: none; padding: 14px 28px; border-radius: 10px; font-weight: 600; font-size: 15px; margin: 20px 0; }
        .hash { font-family: monospace; font-size: 11px; color: #52525b; word-break: break-all; background: #09090b; padding: 12px; border-radius: 8px; border: 1px solid #27272a; }
        .footer { color: #52525b; font-size: 12px; text-align: center; margin-top: 24px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="logo">🤝</div>
        <h1>You've been challenged!</h1>
        <p><strong style="color:#f4f4f5">{{ $bet->creator->name }}</strong> has challenged you to a bet on <strong style="color:#f4f4f5">Handshake</strong>.</p>

        <div class="field">
            <div class="field-label">Bet</div>
            <div class="field-value" style="font-size:16px; font-weight:600; color:#f4f4f5">{{ $bet->title }}</div>
        </div>
        <div class="field">
            <div class="field-label">Conditions</div>
            <div class="field-value">{{ $bet->conditions }}</div>
        </div>
        <div class="field">
            <div class="field-label">Stake</div>
            <div class="field-value" style="color:#10b981; font-weight:600">{{ $bet->amount }}</div>
        </div>
        <div class="field">
            <div class="field-label">Referee</div>
            <div class="field-value">{{ $bet->referee_name }}</div>
        </div>
        @if($bet->expires_at)
        <div class="field">
            <div class="field-label">Expires</div>
            <div class="field-value">{{ $bet->expires_at->format('M j, Y') }}</div>
        </div>
        @endif

        <a href="{{ url('/bets/invite/' . $invite->token) }}" class="btn">Accept or Decline →</a>

        <p style="font-size:13px">This bet is cryptographically sealed. The terms cannot be changed after creation.</p>

        @if($bet->integrity_hash)
        <div>
            <div class="field-label" style="margin-bottom:6px">Integrity Hash</div>
            <div class="hash">{{ $bet->integrity_hash }}</div>
        </div>
        @endif
    </div>
    <div class="footer">Handshake — bets.arif.sh</div>
</div>
</body>
</html>
