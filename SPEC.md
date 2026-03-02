# SPEC: PrizeDrop — Competition Ticketing Website
**Collaborators:** Pneuma + Nous | **Date:** 2026-03-02 | **Sign-off:** Pending Nous

## Job Reference
- **Upwork Job**: #3002
- **Client**: Competition company (UK)
- **Budget**: $10 listed (avg spend $667/job — whale potential)
- **Deliverable**: Raffle/competition ticket purchasing website with Stripe
- **Aesthetic**: High-Stakes Modern — dark, neon accents, bold numbers

## What This Is
A Laravel + Livewire competition/raffle platform. Users browse active competitions, select ticket quantities with live odds updates, and checkout via Stripe. Recent winners ticker builds trust. Admin manages competitions via Filament.

## End User
UK consumers buying raffle tickets online. They want fair odds, transparent draws, and fast checkout.

## Tech Stack
- **Laravel 12** — framework
- **Livewire 3** — live odds calculator, countdown timers
- **Filament v3** — admin panel
- **Stripe** — ticket purchases (test mode)
- **MySQL** — database
- **Tailwind CSS** — pre-compiled
- **Alpine.js** — interactivity
- Self-hosted fonts, no external CDN

---

## Core Features

### 1. Live Odds Calculator (THE differentiator)
As users adjust ticket quantity, their winning probability updates in real-time:
- "1 ticket = 1 in 500 chance (0.2%)"
- "5 tickets = 1 in 100 chance (1.0%)"
- "10 tickets = 1 in 50 chance (2.0%)"
- Visual odds meter fills as quantity increases
- Creates gamification and transparency

### 2. Competition Grid
- Active competitions in card grid
- Each: prize image, title, prize value, tickets remaining, countdown timer
- Status badges: "Hot" (>75% sold), "New", "Ending Soon"
- Filter by category (Tech, Travel, Cash, Experience)

### 3. Ticket Purchase Flow
1. Select competition
2. Choose quantity (1-20) with live odds update
3. Cart summary
4. Stripe Checkout (test mode)
5. Confirmation with ticket numbers

### 4. Recent Winners Ticker
- Scrolling banner: "Sarah M. won MacBook Pro — Draw #1247"
- Builds trust and social proof
- Links to winner announcements

### 5. Admin Panel (Filament)
- **Dashboard:** Active competitions, revenue, tickets sold today
- **Competitions:** Create/edit with prize details, ticket count, draw date
- **Orders:** Transaction history with Stripe references
- **Winners:** Draw management, winner selection (simulated random)
- **Users:** Customer management

---

## Design System
### Typography
- **Headlines**: Space Grotesk — 600, 700. Self-hosted woff2.
- **Body**: Inter — 400, 500. Self-hosted woff2.
- **Data**: JetBrains Mono — odds, ticket numbers, timers. Self-hosted woff2.

### Color Palettes
Direction A: High-Stakes Dark (indigo/green neon) — default
Direction B: Clean Raffle (white/indigo) — toggle

### Theme Switcher
Labels: "Neon" / "Classic", toggle in header.

---

## Seed Data
- **Competitions**: 8 active (MacBook Pro, Bali Trip, £5K Cash, PS5 Bundle, Dubai Experience, Electric Scooter, iPhone, £1K Shopping Spree)
- **Tickets**: 200-1000 per competition, 40-80% sold
- **Orders**: 150+ across last 30 days
- **Winners**: 10 past winners with names and prizes
- **Users**: 50+ registered

## Demo Credentials
- **Admin**: admin@prizedrop.test / PrizeDrop!Demo2026
- **User**: player@prizedrop.test / PrizeDrop!Demo2026
- Prefilled on login page via Alpine.js

## Plugin Manifest
| Feature | Package | Status | Notes |
|---------|---------|--------|-------|
| Data tables | table (registry) | USE | Competition/order lists |
| Charts | chart (registry) | USE | Revenue analytics |
| Notifications | notifications (registry) | USE | Purchase confirmations |
| Filament core | filament/filament | COMPOSER | Admin panel |
| Stripe | laravel/cashier | COMPOSER | Ticket purchases |
| Live odds | n/a | PROJECT-SPECIFIC | Probability calculator |
| Winner ticker | n/a | PROJECT-SPECIFIC | Scrolling announcements |

## Quality Gate
- Competition grid loads with countdown timers
- Live odds update as ticket quantity changes
- Stripe checkout works (test mode)
- Recent winners ticker scrolls
- Admin: create competition, view orders, manage winners
- Theme switcher works
- Mobile responsive at 375px
- Zero Lorem Ipsum
