<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PrizeDrop' }} — Win Big. Play Fair.</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(99, 102, 241, 0.3); }
            50% { box-shadow: 0 0 40px rgba(99, 102, 241, 0.6); }
        }
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        @keyframes ticket-appear {
            0% { opacity: 0; transform: translateY(10px) rotateX(20deg); }
            100% { opacity: 1; transform: translateY(0) rotateX(0); }
        }
        .ticket-appear {
            animation: ticket-appear 0.4s ease-out forwards;
        }
    </style>
</head>
<body class="bg-prize-bg text-prize-text antialiased" style="font-family: system-ui, -apple-system, sans-serif;">

    {{-- Winners Ticker --}}
    @if(isset($recentWinners) && $recentWinners->count() > 0)
    <div class="bg-prize-surface border-b border-indigo-900/50 overflow-hidden">
        <div class="flex items-center">
            <div class="bg-green-500/20 text-green-400 px-4 py-2 text-xs font-bold uppercase tracking-widest whitespace-nowrap z-10 border-r border-indigo-900/50">
                Recent Winners
            </div>
            <div class="flex-1 overflow-hidden">
                <div class="flex animate-marquee whitespace-nowrap py-2">
                    @foreach($recentWinners as $w)
                    <span class="mx-6 text-sm text-gray-400">
                        <span class="text-green-400 font-semibold">{{ $w->user->name }}</span>
                        won
                        <span class="text-white font-semibold">{{ $w->prize_name }}</span>
                        <span class="text-gray-500">&middot;</span>
                        <span class="text-indigo-400">{{ $w->ticket_number }}</span>
                    </span>
                    @endforeach
                    {{-- Duplicate for seamless loop --}}
                    @foreach($recentWinners as $w)
                    <span class="mx-6 text-sm text-gray-400">
                        <span class="text-green-400 font-semibold">{{ $w->user->name }}</span>
                        won
                        <span class="text-white font-semibold">{{ $w->prize_name }}</span>
                        <span class="text-gray-500">&middot;</span>
                        <span class="text-indigo-400">{{ $w->ticket_number }}</span>
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Navigation --}}
    <nav class="border-b border-indigo-900/30 bg-prize-bg/80 backdrop-blur-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 bg-indigo-500 rounded-lg flex items-center justify-center group-hover:bg-indigo-400 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white" style="font-family: Georgia, 'Times New Roman', serif;">PrizeDrop</span>
                </a>
                <div class="flex items-center gap-8">
                    <a href="{{ route('competitions.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors {{ request()->routeIs('competitions.*') || request()->routeIs('home') ? 'text-white' : '' }}">Competitions</a>
                    <a href="{{ route('winners.index') }}" class="text-sm text-gray-400 hover:text-white transition-colors {{ request()->routeIs('winners.*') ? 'text-white' : '' }}">Winners</a>
                    <a href="/admin" class="text-xs text-gray-500 hover:text-indigo-400 transition-colors border border-gray-700 rounded px-3 py-1.5 hover:border-indigo-500/50">Admin</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    </div>
    @endif

    {{-- Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-t border-indigo-900/30 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-indigo-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                            </svg>
                        </div>
                        <span class="font-bold text-white" style="font-family: Georgia, 'Times New Roman', serif;">PrizeDrop</span>
                    </div>
                    <p class="text-sm text-gray-500 leading-relaxed">Transparent raffles with real prizes. Every ticket counted, every draw verified. UK-based and fully regulated.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Quick Links</h4>
                    <div class="space-y-2">
                        <a href="{{ route('competitions.index') }}" class="block text-sm text-gray-500 hover:text-white transition-colors">Browse Competitions</a>
                        <a href="{{ route('winners.index') }}" class="block text-sm text-gray-500 hover:text-white transition-colors">Past Winners</a>
                    </div>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Trust & Safety</h4>
                    <div class="space-y-2 text-sm text-gray-500">
                        <p>Provably fair draws</p>
                        <p>Verified winners</p>
                        <p>UK Gambling Commission</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-indigo-900/30 mt-8 pt-8 text-center text-xs text-gray-600">
                &copy; {{ date('Y') }} PrizeDrop Ltd. All rights reserved. 18+ only. Please play responsibly.
            </div>
        </div>
    </footer>

    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
</body>
</html>
