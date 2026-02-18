<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Handshake') — Friendly Bets</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        zinc: {
                            850: '#1e1e24',
                            950: '#09090b',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { background-color: #09090b; }
    </style>
    @stack('styles')
</head>
<body class="h-full text-zinc-100 antialiased">

<!-- Navigation -->
<nav class="border-b border-zinc-800 bg-zinc-950/80 backdrop-blur-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl">
                <span class="bg-zinc-800 rounded-lg p-1.5 text-2xl leading-none">🤝</span>
                <span class="text-zinc-100">Handshake</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm text-zinc-400 hover:text-zinc-100 transition-colors">Dashboard</a>
                    <a href="{{ route('bets.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm px-4 py-2 rounded-lg font-medium transition-colors">+ New Bet</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-zinc-500 hover:text-zinc-300 transition-colors">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-zinc-400 hover:text-zinc-100 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm px-4 py-2 rounded-lg font-medium transition-colors">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
@if(session('success') || session('error') || session('info'))
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
    @if(session('success'))
        <div class="bg-emerald-900/50 border border-emerald-700 text-emerald-300 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif
    @if(session('info'))
        <div class="bg-blue-900/50 border border-blue-700 text-blue-300 px-4 py-3 rounded-lg text-sm">
            {{ session('info') }}
        </div>
    @endif
</div>
@endif

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="border-t border-zinc-800 mt-20 py-8">
    <div class="max-w-6xl mx-auto px-4 text-center text-zinc-600 text-sm">
        <span class="text-2xl">🤝</span>
        <p class="mt-2">Handshake — Put it in writing. Make it count.</p>
    </div>
</footer>

@stack('scripts')
</body>
</html>
