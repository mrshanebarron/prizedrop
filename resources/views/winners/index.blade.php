<x-layout>
    <x-slot:title>Winners</x-slot:title>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-green-900/10 via-transparent to-indigo-900/10"></div>
        <div class="absolute top-10 left-20 w-72 h-72 bg-green-500/5 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <div class="inline-flex items-center gap-2 bg-green-500/10 border border-green-500/20 rounded-full px-4 py-1.5 mb-6">
                <svg class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-green-400 text-xs font-semibold uppercase tracking-wider">Verified Winners</span>
            </div>

            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" style="font-family: Georgia, 'Times New Roman', serif;">
                Our Winners
            </h1>
            <p class="text-gray-400 text-lg max-w-xl mx-auto mb-8">
                Real people, real prizes. Every draw is provably fair and publicly verifiable.
            </p>

            {{-- Stats --}}
            <div class="inline-flex items-center gap-6 bg-prize-surface border border-indigo-900/30 rounded-xl px-8 py-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-green-400" style="font-family: ui-monospace, monospace;">{{ $winners->total() }}</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mt-0.5">Total Winners</div>
                </div>
                <div class="w-px h-10 bg-indigo-900/30"></div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-indigo-400" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($totalPrizesAwarded, 0) }}</div>
                    <div class="text-xs text-gray-500 uppercase tracking-wider mt-0.5">Prizes Awarded</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Winners Grid --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        @if($winners->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($winners as $winner)
            <div class="bg-prize-surface border border-indigo-900/30 rounded-2xl overflow-hidden hover:border-green-500/30 transition-all group">
                {{-- Card Header --}}
                <div class="bg-gradient-to-r from-green-900/20 to-emerald-900/20 px-5 py-4 border-b border-indigo-900/20">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-500/20 rounded-full flex items-center justify-center border border-green-500/20">
                            <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-white font-semibold">{{ $winner->user->name }}</div>
                            <div class="text-xs text-gray-500">Winner</div>
                        </div>
                    </div>
                </div>

                {{-- Card Body --}}
                <div class="p-5 space-y-4">
                    <div>
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Prize Won</div>
                        <div class="text-lg font-bold text-white" style="font-family: Georgia, 'Times New Roman', serif;">{{ $winner->prize_name }}</div>
                    </div>

                    @if($winner->competition)
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Prize Value</div>
                            <div class="text-indigo-400 font-bold" style="font-family: ui-monospace, monospace;">&pound;{{ number_format($winner->competition->prize_value, 0) }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs text-gray-500 uppercase tracking-wider mb-1">Ticket</div>
                            <div class="text-indigo-400 font-semibold text-sm" style="font-family: ui-monospace, monospace;">{{ $winner->ticket_number }}</div>
                        </div>
                    </div>
                    @endif

                    <div class="border-t border-indigo-900/20 pt-3">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $winner->announced_at->format('j F Y') }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $winners->links() }}
        </div>
        @else
        <div class="text-center py-20">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-800 rounded-full mb-4">
                <svg class="w-8 h-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-white mb-2" style="font-family: Georgia, 'Times New Roman', serif;">No winners yet</h3>
            <p class="text-gray-500">The first draw is coming soon. Get your tickets now!</p>
            <a href="{{ route('competitions.index') }}" class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-400 text-white font-semibold px-6 py-3 rounded-xl transition-all mt-6">
                Browse Competitions
            </a>
        </div>
        @endif
    </section>
</x-layout>
