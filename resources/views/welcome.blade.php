<x-layout :recentWinners="$recentWinners">
    <x-slot:title>Home</x-slot:title>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0">
            <img src="/images/hero.jpg" alt="" class="w-full h-full object-cover opacity-15">
            <div class="absolute inset-0 bg-gradient-to-b from-prize-bg/70 via-prize-bg/90 to-prize-bg"></div>
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/20 via-transparent to-purple-900/10"></div>
        <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-500/5 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <div class="inline-flex items-center gap-2 bg-green-500/10 border border-green-500/20 rounded-full px-4 py-1.5 mb-8">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                <span class="text-green-400 text-xs font-semibold uppercase tracking-wider">Live draws every week</span>
            </div>

            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight" style="font-family: Georgia, 'Times New Roman', serif;">
                Win Big.<br>
                <span class="text-indigo-400">Play Fair.</span>
            </h1>

            <p class="text-lg text-gray-400 max-w-xl mx-auto mb-10 leading-relaxed">
                Transparent raffles with real prizes. Pick your tickets, see your odds in real time, and watch the draw live. From tech to travel — something for everyone.
            </p>

            <a href="#competitions" class="inline-flex items-center gap-3 bg-indigo-500 hover:bg-indigo-400 text-white font-semibold px-8 py-4 rounded-xl transition-all pulse-glow hover:scale-105">
                Browse Competitions
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </section>

    {{-- Stats Bar --}}
    <section class="border-y border-indigo-900/30 bg-prize-surface/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 divide-x divide-indigo-900/30">
                <div class="py-6 text-center">
                    <div class="text-3xl font-bold text-white" style="font-family: ui-monospace, monospace;">{{ $stats['active_competitions'] }}</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">Active Competitions</div>
                </div>
                <div class="py-6 text-center">
                    <div class="text-3xl font-bold text-indigo-400" style="font-family: ui-monospace, monospace;">{{ $stats['total_prizes'] }}</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">Total Prize Pool</div>
                </div>
                <div class="py-6 text-center">
                    <div class="text-3xl font-bold text-green-400" style="font-family: ui-monospace, monospace;">{{ $stats['winners_this_month'] }}</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mt-1">Winners This Month</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Competition Grid --}}
    <section id="competitions" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {{-- Category Filter --}}
        <div x-data="{ filter: 'all' }" class="space-y-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <h2 class="text-2xl font-bold text-white" style="font-family: Georgia, 'Times New Roman', serif;">Live Competitions</h2>
                <div class="flex items-center gap-2">
                    <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-indigo-500 text-white' : 'text-gray-400 hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition-all">All</button>
                    <button @click="filter = 'tech'" :class="filter === 'tech' ? 'bg-indigo-500 text-white' : 'text-gray-400 hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition-all">Tech</button>
                    <button @click="filter = 'travel'" :class="filter === 'travel' ? 'bg-indigo-500 text-white' : 'text-gray-400 hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition-all">Travel</button>
                    <button @click="filter = 'cash'" :class="filter === 'cash' ? 'bg-indigo-500 text-white' : 'text-gray-400 hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition-all">Cash</button>
                    <button @click="filter = 'experience'" :class="filter === 'experience' ? 'bg-indigo-500 text-white' : 'text-gray-400 hover:text-white'" class="px-3 py-1.5 rounded-lg text-xs font-semibold uppercase tracking-wider transition-all">Experience</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($competitions as $comp)
                <div
                    x-show="filter === 'all' || filter === '{{ $comp->category }}'"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group"
                >
                    <a href="{{ route('competitions.show', $comp) }}" class="block bg-prize-surface border border-indigo-900/30 rounded-2xl overflow-hidden hover:border-indigo-500/50 transition-all hover:-translate-y-1 hover:shadow-lg hover:shadow-indigo-500/10">
                        {{-- Prize Visual --}}
                        <div class="relative h-44 bg-gradient-to-br {{ match($comp->category) { 'tech' => 'from-blue-900/60 to-indigo-900/60', 'travel' => 'from-emerald-900/60 to-teal-900/60', 'cash' => 'from-amber-900/60 to-yellow-900/60', 'experience' => 'from-purple-900/60 to-pink-900/60', default => 'from-indigo-900/60 to-purple-900/60' } }} flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $comp->category_icon }}" />
                            </svg>

                            {{-- Badges --}}
                            <div class="absolute top-3 left-3 flex gap-2">
                                <span class="bg-black/40 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded-full">{{ $comp->category_label }}</span>
                            </div>
                            <div class="absolute top-3 right-3 flex gap-2">
                                @if($comp->isHot())
                                <span class="bg-red-500/90 text-white text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider animate-pulse">Hot</span>
                                @endif
                                @if($comp->isEndingSoon())
                                <span class="bg-amber-500/90 text-white text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Ending Soon</span>
                                @endif
                            </div>

                            {{-- Prize Value --}}
                            <div class="absolute bottom-3 right-3">
                                <div class="bg-black/60 backdrop-blur-sm rounded-lg px-3 py-1.5">
                                    <span class="text-xl font-bold text-white" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($comp->prize_value, 0) }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-5 space-y-4">
                            <h3 class="text-base font-bold text-white group-hover:text-indigo-400 transition-colors leading-snug" style="font-family: Georgia, 'Times New Roman', serif;">{{ $comp->title }}</h3>

                            {{-- Progress Bar --}}
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">{{ number_format($comp->tickets_sold) }} / {{ number_format($comp->total_tickets) }} sold</span>
                                    <span class="{{ $comp->isHot() ? 'text-red-400' : 'text-indigo-400' }} font-semibold" style="font-family: ui-monospace, monospace;">{{ $comp->percentSold() }}%</span>
                                </div>
                                <div class="w-full bg-gray-800 rounded-full h-2 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500 {{ $comp->isHot() ? 'bg-gradient-to-r from-red-500 to-orange-500' : 'bg-gradient-to-r from-indigo-500 to-purple-500' }}" style="width: {{ $comp->percentSold() }}%"></div>
                                </div>
                            </div>

                            {{-- Countdown --}}
                            <div x-data="countdown('{{ $comp->draw_date->toIso8601String() }}')" x-init="start()" class="flex items-center gap-1.5 text-xs text-gray-500">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span x-text="display" class="font-medium" style="font-family: ui-monospace, monospace;"></span>
                            </div>

                            {{-- Footer --}}
                            <div class="flex items-center justify-between pt-3 border-t border-indigo-900/20">
                                <div>
                                    <span class="text-xs text-gray-500">per ticket</span>
                                    <div class="text-lg font-bold text-white" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($comp->ticket_price, 2) }}</div>
                                </div>
                                <span class="inline-flex items-center gap-1.5 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-4 py-2 rounded-lg text-sm font-semibold group-hover:bg-indigo-500 group-hover:text-white transition-all">
                                    Enter Now
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        function countdown(dateStr) {
            return {
                display: '',
                interval: null,
                start() {
                    const target = new Date(dateStr).getTime();
                    const update = () => {
                        const now = Date.now();
                        const diff = target - now;
                        if (diff <= 0) {
                            this.display = 'Draw complete';
                            clearInterval(this.interval);
                            return;
                        }
                        const days = Math.floor(diff / 86400000);
                        const hrs = Math.floor((diff % 86400000) / 3600000);
                        const mins = Math.floor((diff % 3600000) / 60000);
                        const secs = Math.floor((diff % 60000) / 1000);
                        if (days > 0) {
                            this.display = days + 'd ' + hrs + 'h ' + mins + 'm';
                        } else {
                            this.display = hrs + 'h ' + mins + 'm ' + secs + 's';
                        }
                    };
                    update();
                    this.interval = setInterval(update, 1000);
                }
            };
        }
    </script>
</x-layout>
