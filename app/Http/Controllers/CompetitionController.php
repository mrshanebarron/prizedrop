<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Order;
use App\Models\User;
use App\Models\Winner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::where('status', 'active')
            ->where('draw_date', '>', now())
            ->orderBy('draw_date')
            ->get();

        $recentWinners = Winner::with(['user', 'competition'])
            ->orderByDesc('announced_at')
            ->limit(10)
            ->get();

        $stats = [
            'active_competitions' => Competition::where('status', 'active')->count(),
            'total_prizes' => '£' . number_format(Competition::sum('prize_value'), 0),
            'winners_this_month' => Winner::where('announced_at', '>=', now()->startOfMonth())->count(),
        ];

        return view('welcome', compact('competitions', 'recentWinners', 'stats'));
    }

    public function show(Competition $competition)
    {
        $competition->load(['orders.user']);

        return view('competitions.show', compact('competition'));
    }

    public function purchase(Request $request, Competition $competition)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:20',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        if ($competition->status !== 'active') {
            return back()->with('error', 'This competition is no longer active.');
        }

        if ($validated['quantity'] > $competition->ticketsRemaining()) {
            return back()->with('error', 'Not enough tickets remaining.');
        }

        return DB::transaction(function () use ($validated, $competition) {
            // Find or create user
            $user = User::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'password' => bcrypt('PrizeDrop!Demo2026'),
                ]
            );

            $ticketNumbers = Order::generateTicketNumbers($validated['quantity']);
            $totalPrice = $validated['quantity'] * $competition->ticket_price;

            $order = Order::create([
                'user_id' => $user->id,
                'competition_id' => $competition->id,
                'quantity' => $validated['quantity'],
                'total_price' => $totalPrice,
                'ticket_numbers' => $ticketNumbers,
                'stripe_payment_id' => 'sim_' . bin2hex(random_bytes(12)),
                'status' => 'completed',
            ]);

            $competition->increment('tickets_sold', $validated['quantity']);

            return redirect()->route('orders.confirmation', $order)
                ->with('success', 'Tickets purchased successfully!');
        });
    }

    public function confirmation(Order $order)
    {
        $order->load(['competition', 'user']);

        return view('orders.confirmation', compact('order'));
    }

    public function winners()
    {
        $winners = Winner::with(['user', 'competition'])
            ->orderByDesc('announced_at')
            ->paginate(12);

        $totalPrizesAwarded = Winner::join('competitions', 'winners.competition_id', '=', 'competitions.id')
            ->sum('competitions.prize_value');

        return view('winners.index', compact('winners', 'totalPrizesAwarded'));
    }
}
