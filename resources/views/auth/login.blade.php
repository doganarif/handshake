@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="min-h-[calc(100vh-64px)] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <span class="text-5xl">🤝</span>
            <h1 class="text-2xl font-bold text-zinc-100 mt-4">Welcome back</h1>
            <p class="text-zinc-500 text-sm mt-1">Log in to manage your bets</p>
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

        @if(session('info'))
            <div class="bg-blue-900/50 border border-blue-700 rounded-xl p-4 mb-6 text-blue-300 text-sm">
                {{ session('info') }}
            </div>
        @endif

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full bg-zinc-800 border border-zinc-700 rounded-xl px-4 py-3 text-zinc-100 placeholder-zinc-600 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
                </div>
                <div class="flex items-center">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="text-emerald-500">
                        <span class="text-sm text-zinc-400">Remember me</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3 rounded-xl transition-colors">
                    Log In
                </button>
            </form>
        </div>

        <p class="text-center text-zinc-500 text-sm mt-6">
            Don't have an account? <a href="{{ route('register') }}" class="text-emerald-400 hover:text-emerald-300">Sign up</a>
        </p>
    </div>
</div>
@endsection
