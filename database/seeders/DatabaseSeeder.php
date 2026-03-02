<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\Order;
use App\Models\User;
use App\Models\Winner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@prizedrop.test',
            'password' => bcrypt('PrizeDrop!Demo2026'),
            'email_verified_at' => now(),
        ]);

        // Player user
        $player = User::create([
            'name' => 'James Cooper',
            'email' => 'player@prizedrop.test',
            'password' => bcrypt('PrizeDrop!Demo2026'),
            'email_verified_at' => now(),
        ]);

        // 50 fake users
        $fakeNames = [
            'Oliver Thompson', 'Charlotte Davies', 'George Wilson', 'Amelia Brown', 'Harry Johnson',
            'Isabella Taylor', 'Jack Williams', 'Mia Jones', 'Leo Evans', 'Sophia Thomas',
            'Freddie Roberts', 'Lily Walker', 'Oscar Robinson', 'Ella Wright', 'Archie Hall',
            'Grace Green', 'Charlie Lewis', 'Poppy Harris', 'Henry Clark', 'Evie Jackson',
            'Arthur King', 'Ivy Baker', 'Alfie Turner', 'Emily Scott', 'Edward Morris',
            'Ava Mitchell', 'Jacob Adams', 'Daisy Phillips', 'Noah Campbell', 'Ruby Parker',
            'Ethan White', 'Florence Hill', 'Logan Hughes', 'Willow Price', 'Lucas Bennett',
            'Rosie Wood', 'Max Barnes', 'Chloe Brooks', 'James Kelly', 'Harper Dixon',
            'Daniel Gray', 'Sienna Foster', 'Samuel Reed', 'Layla Howard', 'Benjamin Ward',
            'Aria Cooper', 'Thomas Murray', 'Luna Morgan', 'Alexander Bell', 'Millie Cox',
        ];

        $fakeUsers = collect();
        foreach ($fakeNames as $i => $name) {
            $fakeUsers->push(User::create([
                'name' => $name,
                'email' => 'user' . ($i + 1) . '@example.com',
                'password' => bcrypt('PrizeDrop!Demo2026'),
                'email_verified_at' => now(),
            ]));
        }

        $allUsers = $fakeUsers->merge([$player]);

        // 8 Active competitions
        $competitions = [
            [
                'title' => 'MacBook Pro M4',
                'slug' => 'macbook-pro',
                'description' => 'Win a brand new MacBook Pro with M4 chip, 16GB RAM, and 512GB SSD. The ultimate creative powerhouse for professionals and creators who demand the very best. Retina display, all-day battery life, and the fastest Apple silicon yet.',
                'prize_name' => 'MacBook Pro M4',
                'prize_value' => 2499.00,
                'category' => 'tech',
                'ticket_price' => 4.99,
                'total_tickets' => 800,
                'tickets_sold' => 612,
                'draw_date' => now()->addDays(7),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => 'Luxury Bali Getaway',
                'slug' => 'bali-trip',
                'description' => 'Escape to paradise with a 10-night luxury stay in Bali for two. Includes flights from London Heathrow, private villa with infinity pool, daily breakfast, spa treatments, and guided temple tours. Your dream holiday awaits.',
                'prize_name' => 'Bali Trip for Two',
                'prize_value' => 3500.00,
                'category' => 'travel',
                'ticket_price' => 3.99,
                'total_tickets' => 1000,
                'tickets_sold' => 423,
                'draw_date' => now()->addDays(21),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => '£5,000 Cash Prize',
                'slug' => 'five-thousand-cash',
                'description' => 'Cold hard cash — £5,000 deposited straight into your bank account. No strings attached, no restrictions. Pay off bills, treat yourself, invest it, or save for a rainy day. The choice is entirely yours.',
                'prize_name' => '£5,000 Cash',
                'prize_value' => 5000.00,
                'category' => 'cash',
                'ticket_price' => 4.99,
                'total_tickets' => 500,
                'tickets_sold' => 410,
                'draw_date' => now()->addDays(5),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => 'PS5 Pro Ultimate Bundle',
                'slug' => 'ps5-bundle',
                'description' => 'The complete gaming setup: PS5 Pro console, DualSense Edge controller, Pulse Elite headset, 2TB expansion SSD, and 5 top-rated games of your choice. Gaming nirvana delivered to your door.',
                'prize_name' => 'PS5 Pro Bundle',
                'prize_value' => 699.00,
                'category' => 'tech',
                'ticket_price' => 1.99,
                'total_tickets' => 500,
                'tickets_sold' => 287,
                'draw_date' => now()->addDays(12),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => 'Dubai VIP Experience',
                'slug' => 'dubai-experience',
                'description' => '5 nights at the Burj Al Arab, desert safari in a private Land Rover, helicopter tour of Palm Jumeirah, Michelin-star dining experiences, and first-class Emirates flights. The ultimate luxury experience.',
                'prize_name' => 'Dubai VIP Package',
                'prize_value' => 4200.00,
                'category' => 'experience',
                'ticket_price' => 4.99,
                'total_tickets' => 750,
                'tickets_sold' => 589,
                'draw_date' => now()->addDays(14),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => 'Xiaomi Electric Scooter Pro',
                'slug' => 'electric-scooter',
                'description' => 'The Xiaomi Electric Scooter 4 Ultra — 70km range, 25mph top speed, dual suspension, and app connectivity. Plus a premium helmet, lock, and phone mount. Your daily commute, transformed.',
                'prize_name' => 'Electric Scooter',
                'prize_value' => 899.00,
                'category' => 'tech',
                'ticket_price' => 2.49,
                'total_tickets' => 400,
                'tickets_sold' => 178,
                'draw_date' => now()->addDays(18),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => 'iPhone 16 Pro Max',
                'slug' => 'iphone-16-pro',
                'description' => 'Apple iPhone 16 Pro Max 256GB in Desert Titanium. A17 Pro chip, 48MP camera system, titanium design, USB-C, and all-day battery. The most advanced iPhone ever, fresh out of the box.',
                'prize_name' => 'iPhone 16 Pro Max',
                'prize_value' => 1199.00,
                'category' => 'tech',
                'ticket_price' => 2.99,
                'total_tickets' => 600,
                'tickets_sold' => 471,
                'draw_date' => now()->addDays(9),
                'status' => 'active',
                'image_url' => null,
            ],
            [
                'title' => '£1,000 Shopping Spree',
                'slug' => 'shopping-spree',
                'description' => '£1,000 in vouchers split across Selfridges, John Lewis, and Amazon. Treat yourself to designer fashion, homeware, gadgets, or anything your heart desires. A proper retail therapy package.',
                'prize_name' => '£1,000 Shopping Spree',
                'prize_value' => 1000.00,
                'category' => 'cash',
                'ticket_price' => 1.99,
                'total_tickets' => 300,
                'tickets_sold' => 234,
                'draw_date' => now()->addDays(16),
                'status' => 'active',
                'image_url' => null,
            ],
        ];

        $createdCompetitions = collect();
        foreach ($competitions as $data) {
            $createdCompetitions->push(Competition::create($data));
        }

        // 3 Completed competitions for past winners
        $completedCompetitions = [
            [
                'title' => 'Samsung Galaxy S24 Ultra',
                'slug' => 'samsung-galaxy-s24',
                'description' => 'Samsung Galaxy S24 Ultra with S Pen, 200MP camera, and titanium frame.',
                'prize_name' => 'Samsung Galaxy S24 Ultra',
                'prize_value' => 1299.00,
                'category' => 'tech',
                'ticket_price' => 2.99,
                'total_tickets' => 500,
                'tickets_sold' => 500,
                'draw_date' => now()->subDays(10),
                'status' => 'drawn',
                'image_url' => null,
            ],
            [
                'title' => 'Greek Islands Cruise',
                'slug' => 'greek-islands-cruise',
                'description' => '7-night Mediterranean cruise for two with all-inclusive drinks package.',
                'prize_name' => 'Greek Islands Cruise',
                'prize_value' => 2800.00,
                'category' => 'travel',
                'ticket_price' => 3.99,
                'total_tickets' => 600,
                'tickets_sold' => 600,
                'draw_date' => now()->subDays(5),
                'status' => 'drawn',
                'image_url' => null,
            ],
            [
                'title' => '£2,000 Cash Giveaway',
                'slug' => 'two-thousand-cash',
                'description' => '£2,000 straight to your bank account, no questions asked.',
                'prize_name' => '£2,000 Cash',
                'prize_value' => 2000.00,
                'category' => 'cash',
                'ticket_price' => 1.99,
                'total_tickets' => 400,
                'tickets_sold' => 400,
                'draw_date' => now()->subDays(2),
                'status' => 'drawn',
                'image_url' => null,
            ],
        ];

        $completedComps = collect();
        foreach ($completedCompetitions as $data) {
            $completedComps->push(Competition::create($data));
        }

        // Generate 150+ orders across active competitions
        $orderCount = 0;
        foreach ($createdCompetitions as $comp) {
            $numOrders = rand(12, 25);
            for ($i = 0; $i < $numOrders; $i++) {
                $user = $allUsers->random();
                $qty = rand(1, 8);
                $ticketNumbers = Order::generateTicketNumbers($qty);
                Order::create([
                    'user_id' => $user->id,
                    'competition_id' => $comp->id,
                    'quantity' => $qty,
                    'total_price' => $qty * $comp->ticket_price,
                    'ticket_numbers' => $ticketNumbers,
                    'stripe_payment_id' => 'sim_' . bin2hex(random_bytes(12)),
                    'status' => 'completed',
                    'created_at' => now()->subDays(rand(1, 30))->subHours(rand(0, 23)),
                ]);
                $orderCount++;
            }
        }

        // Orders for completed competitions
        foreach ($completedComps as $comp) {
            $numOrders = rand(15, 25);
            for ($i = 0; $i < $numOrders; $i++) {
                $user = $allUsers->random();
                $qty = rand(1, 10);
                $ticketNumbers = Order::generateTicketNumbers($qty);
                Order::create([
                    'user_id' => $user->id,
                    'competition_id' => $comp->id,
                    'quantity' => $qty,
                    'total_price' => $qty * $comp->ticket_price,
                    'ticket_numbers' => $ticketNumbers,
                    'stripe_payment_id' => 'sim_' . bin2hex(random_bytes(12)),
                    'status' => 'completed',
                    'created_at' => $comp->draw_date->subDays(rand(1, 20)),
                ]);
            }
        }

        // 10 Past winners from the 3 completed competitions
        $winnerData = [
            ['comp' => 0, 'prize' => 'Samsung Galaxy S24 Ultra', 'days_ago' => 10],
            ['comp' => 0, 'prize' => 'Samsung Galaxy S24 Ultra', 'days_ago' => 10],
            ['comp' => 0, 'prize' => 'Samsung Galaxy S24 Ultra', 'days_ago' => 10],
            ['comp' => 1, 'prize' => 'Greek Islands Cruise', 'days_ago' => 5],
            ['comp' => 1, 'prize' => 'Greek Islands Cruise', 'days_ago' => 5],
            ['comp' => 1, 'prize' => 'Greek Islands Cruise', 'days_ago' => 5],
            ['comp' => 1, 'prize' => 'Greek Islands Cruise', 'days_ago' => 5],
            ['comp' => 2, 'prize' => '£2,000 Cash', 'days_ago' => 2],
            ['comp' => 2, 'prize' => '£2,000 Cash', 'days_ago' => 2],
            ['comp' => 2, 'prize' => '£2,000 Cash', 'days_ago' => 2],
        ];

        foreach ($winnerData as $w) {
            $user = $allUsers->random();
            $comp = $completedComps[$w['comp']];
            Winner::create([
                'competition_id' => $comp->id,
                'user_id' => $user->id,
                'ticket_number' => 'PD-' . str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT),
                'prize_name' => $w['prize'],
                'announced_at' => now()->subDays($w['days_ago'])->subHours(rand(0, 12)),
            ]);
        }
    }
}
