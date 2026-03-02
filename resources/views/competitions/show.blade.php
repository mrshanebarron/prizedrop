<x-layout>
    <x-slot:title>{{ $competition->title }}</x-slot:title>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br {{ match($competition->category) { 'tech' => 'from-blue-900/30 to-indigo-900/20', 'travel' => 'from-emerald-900/30 to-teal-900/20', 'cash' => 'from-amber-900/30 to-yellow-900/20', 'experience' => 'from-purple-900/30 to-pink-900/20', default => 'from-indigo-900/30 to-purple-900/20' } }}"></div>
        <div class="absolute top-10 right-20 w-96 h-96 bg-indigo-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-10 w-72 h-72 bg-purple-500/5 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                {{-- Left: Prize Info --}}
                <div class="space-y-6">
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 bg-black/30 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1.5 rounded-full border border-white/10">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $competition->category_icon }}" />
                            </svg>
                            {{ $competition->category_label }}
                        </span>
                        @if($competition->isHot())
                        <span class="bg-red-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider animate-pulse">Hot</span>
                        @endif
                        @if($competition->isEndingSoon())
                        <span class="bg-amber-500/90 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">Ending Soon</span>
                        @endif
                    </div>

                    <h1 class="text-4xl md:text-5xl font-bold text-white leading-tight" style="font-family: Georgia, 'Times New Roman', serif;">
                        {{ $competition->title }}
                    </h1>

                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-bold text-indigo-400" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($competition->prize_value, 0) }}</span>
                        <span class="text-sm text-gray-500">prize value</span>
                    </div>

                    <p class="text-gray-400 leading-relaxed text-lg">{{ $competition->description }}</p>

                    {{-- Progress --}}
                    <div class="bg-prize-surface border border-indigo-900/30 rounded-xl p-5 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-400">Tickets Sold</span>
                            <span class="text-sm font-bold {{ $competition->isHot() ? 'text-red-400' : 'text-indigo-400' }}" style="font-family: ui-monospace, monospace;">
                                {{ number_format($competition->tickets_sold) }} / {{ number_format($competition->total_tickets) }}
                            </span>
                        </div>
                        <div class="w-full bg-gray-800 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $competition->isHot() ? 'bg-gradient-to-r from-red-500 to-orange-500' : 'bg-gradient-to-r from-indigo-500 to-purple-500' }}" style="width: {{ $competition->percentSold() }}%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-500">
                            <span>{{ $competition->percentSold() }}% sold</span>
                            <span class="text-green-400 font-semibold">{{ number_format($competition->ticketsRemaining()) }} remaining</span>
                        </div>
                    </div>

                    {{-- Countdown --}}
                    <div x-data="countdown('{{ $competition->draw_date->toIso8601String() }}')" x-init="start()" class="bg-prize-surface border border-indigo-900/30 rounded-xl p-5">
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Draw Date</div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-white font-semibold">{{ $competition->draw_date->format('l j F Y, g:ia') }}</span>
                        </div>
                        <div class="mt-2 text-sm text-indigo-400 font-medium" style="font-family: ui-monospace, monospace;" x-text="display"></div>
                    </div>
                </div>

                {{-- Right: Purchase Form + Odds --}}
                <div class="space-y-6">
                    {{-- Odds Calculator --}}
                    <div x-data="{
                        qty: 1,
                        totalTickets: {{ $competition->total_tickets }},
                        ticketsSold: {{ $competition->tickets_sold }},
                        ticketPrice: {{ $competition->ticket_price }},
                        get remaining() { return this.totalTickets - this.ticketsSold; },
                        get ratio() { return this.qty > 0 ? Math.round(this.totalTickets / this.qty) : 0; },
                        get percent() { return this.qty > 0 ? ((this.qty / this.totalTickets) * 100).toFixed(2) : 0; },
                        get totalPrice() { return (this.qty * this.ticketPrice).toFixed(2); },
                        get maxQty() { return Math.min(20, this.remaining); }
                    }" class="bg-prize-surface border border-indigo-900/30 rounded-2xl overflow-hidden">
                        <div class="bg-gradient-to-r {{ match($competition->category) { 'tech' => 'from-blue-900/40 to-indigo-900/40', 'travel' => 'from-emerald-900/40 to-teal-900/40', 'cash' => 'from-amber-900/40 to-yellow-900/40', 'experience' => 'from-purple-900/40 to-pink-900/40', default => 'from-indigo-900/40 to-purple-900/40' } }} px-6 py-4 border-b border-indigo-900/30">
                            <h3 class="text-lg font-bold text-white" style="font-family: Georgia, 'Times New Roman', serif;">Your Odds Calculator</h3>
                            <p class="text-xs text-gray-400 mt-1">Select tickets to see your chances in real time</p>
                        </div>

                        <div class="p-6 space-y-6">
                            {{-- Quantity Selector --}}
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wider block mb-3">Number of Tickets</label>
                                <div class="flex items-center gap-4">
                                    <button @click="qty = Math.max(1, qty - 1)" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-gray-700 text-white font-bold flex items-center justify-center transition-colors">-</button>
                                    <div class="flex-1 text-center">
                                        <input type="number" x-model.number="qty" min="1" :max="maxQty" class="w-full bg-gray-800/50 border border-indigo-900/30 rounded-lg text-center text-2xl font-bold text-white py-3 focus:outline-none focus:border-indigo-500/50" style="font-family: ui-monospace, monospace;">
                                    </div>
                                    <button @click="qty = Math.min(maxQty, qty + 1)" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-gray-700 text-white font-bold flex items-center justify-center transition-colors">+</button>
                                </div>
                                <div class="flex justify-between mt-2 text-xs text-gray-500">
                                    <span>Min: 1</span>
                                    <span>Max: <span x-text="maxQty"></span></span>
                                </div>
                            </div>

                            {{-- Odds Display --}}
                            <div class="bg-prize-bg rounded-xl p-5 space-y-4 border border-indigo-900/20">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-400">Your chances</span>
                                    <span class="text-xs text-indigo-400 font-semibold uppercase tracking-wider">Live Odds</span>
                                </div>

                                <div class="text-center py-3">
                                    <div class="text-3xl font-bold text-white" style="font-family: ui-monospace, monospace;">
                                        <span x-text="qty"></span> in <span x-text="ratio" class="text-indigo-400"></span>
                                    </div>
                                    <div class="text-sm text-gray-500 mt-1">
                                        (<span x-text="percent" class="text-indigo-400 font-semibold"></span>% chance of winning)
                                    </div>
                                </div>

                                {{-- Visual odds meter --}}
                                <div>
                                    <div class="w-full bg-gray-800 rounded-full h-4 overflow-hidden">
                                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 transition-all duration-300" :style="'width: ' + Math.min(100, percent) + '%'"></div>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-600 mt-1">
                                        <span>0%</span>
                                        <span>50%</span>
                                        <span>100%</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Price --}}
                            <div class="flex items-center justify-between bg-indigo-500/10 border border-indigo-500/20 rounded-xl px-5 py-4">
                                <div>
                                    <div class="text-xs text-gray-500 uppercase tracking-wider">Total Price</div>
                                    <div class="text-2xl font-bold text-white mt-0.5" style="font-family: ui-monospace, monospace;">
                                        &pound;<span x-text="totalPrice"></span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-gray-500">&pound;{{ number_format($competition->ticket_price, 2) }} per ticket</div>
                                    <div class="text-sm text-indigo-400 font-semibold" x-text="qty + ' ticket' + (qty > 1 ? 's' : '')"></div>
                                </div>
                            </div>

                            {{-- Purchase Form --}}
                            <form method="POST" action="{{ route('competitions.purchase', $competition) }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="quantity" :value="qty">

                                <div>
                                    <label for="name" class="text-xs text-gray-500 uppercase tracking-wider block mb-1.5">Full Name</label>
                                    <input type="text" name="name" id="name" required placeholder="James Cooper"
                                        value="{{ old('name') }}"
                                        class="w-full bg-gray-800/50 border border-indigo-900/30 rounded-lg text-white px-4 py-3 text-sm focus:outline-none focus:border-indigo-500/50 placeholder-gray-600">
                                    @error('name')
                                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="text-xs text-gray-500 uppercase tracking-wider block mb-1.5">Email Address</label>
                                    <input type="email" name="email" id="email" required placeholder="james@example.com"
                                        value="{{ old('email') }}"
                                        class="w-full bg-gray-800/50 border border-indigo-900/30 rounded-lg text-white px-4 py-3 text-sm focus:outline-none focus:border-indigo-500/50 placeholder-gray-600">
                                    @error('email')
                                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit"
                                    class="w-full bg-indigo-500 hover:bg-indigo-400 text-white font-bold py-4 rounded-xl transition-all hover:scale-[1.02] pulse-glow text-lg">
                                    Buy <span x-text="qty"></span> Ticket<span x-text="qty > 1 ? 's' : ''"></span> &mdash; &pound;<span x-text="totalPrice"></span>
                                </button>
                            </form>

                            <p class="text-xs text-gray-600 text-center leading-relaxed">
                                By purchasing, you agree to our terms. Simulated payment for demo purposes. 18+ only.
                            </p>
                        </div>
                    </div>
                </div>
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
                            this.display = days + 'd ' + hrs + 'h ' + mins + 'm remaining';
                        } else {
                            this.display = hrs + 'h ' + mins + 'm ' + secs + 's remaining';
                        }
                    };
                    update();
                    this.interval = setInterval(update, 1000);
                }
            };
        }
    </script>
</x-layout>
