<x-layout>
    <x-slot:title>Order Confirmed</x-slot:title>

    <section class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        {{-- Success Header --}}
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-green-500/10 border border-green-500/20 rounded-full mb-6">
                <svg class="w-10 h-10 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-3" style="font-family: Georgia, 'Times New Roman', serif;">
                You're In!
            </h1>
            <p class="text-gray-400 text-lg">Your tickets have been confirmed. Good luck!</p>
        </div>

        {{-- Order Card --}}
        <div class="bg-prize-surface border border-indigo-900/30 rounded-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-900/40 to-purple-900/40 px-6 py-4 border-b border-indigo-900/30">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Order Summary</h2>
                    <span class="text-xs text-green-400 font-semibold bg-green-500/10 border border-green-500/20 px-3 py-1 rounded-full uppercase tracking-wider">Confirmed</span>
                </div>
            </div>

            <div class="p-6 space-y-5">
                {{-- Competition --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Competition</span>
                    <span class="text-white font-semibold">{{ $order->competition->title }}</span>
                </div>
                <div class="border-t border-indigo-900/20"></div>

                {{-- Prize --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Prize Value</span>
                    <span class="text-indigo-400 font-bold" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($order->competition->prize_value, 0) }}</span>
                </div>
                <div class="border-t border-indigo-900/20"></div>

                {{-- Quantity --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Tickets Purchased</span>
                    <span class="text-white font-semibold">{{ $order->quantity }}</span>
                </div>
                <div class="border-t border-indigo-900/20"></div>

                {{-- Total --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Total Paid</span>
                    <span class="text-white text-xl font-bold" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($order->total_price, 2) }}</span>
                </div>
                <div class="border-t border-indigo-900/20"></div>

                {{-- Draw Date --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Draw Date</span>
                    <span class="text-white font-semibold">{{ $order->competition->draw_date->format('j M Y, g:ia') }}</span>
                </div>
            </div>

            {{-- Ticket Numbers --}}
            <div class="border-t border-indigo-900/30 px-6 py-5 bg-prize-bg/30">
                <h3 class="text-xs text-gray-500 uppercase tracking-wider mb-4">Your Ticket Numbers</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($order->ticket_numbers as $i => $ticket)
                    <div class="ticket-appear bg-indigo-500/10 border border-indigo-500/20 rounded-lg px-4 py-2.5 text-indigo-400 font-bold text-sm" style="font-family: ui-monospace, monospace; animation-delay: {{ $i * 0.1 }}s;">
                        {{ $ticket }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Payment Ref --}}
            <div class="border-t border-indigo-900/30 px-6 py-4">
                <div class="flex items-center justify-between text-xs text-gray-600">
                    <span>Payment Ref: {{ $order->stripe_payment_id }}</span>
                    <span>{{ $order->created_at->format('j M Y H:i') }}</span>
                </div>
            </div>
        </div>

        {{-- Action --}}
        <div class="text-center mt-10">
            <a href="{{ route('competitions.index') }}" class="inline-flex items-center gap-2 bg-indigo-500/10 hover:bg-indigo-500 text-indigo-400 hover:text-white border border-indigo-500/20 hover:border-indigo-500 font-semibold px-8 py-3.5 rounded-xl transition-all">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                </svg>
                Browse More Competitions
            </a>
        </div>
    </section>
</x-layout>
