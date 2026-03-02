<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'prize_name',
        'prize_value',
        'category',
        'ticket_price',
        'total_tickets',
        'tickets_sold',
        'draw_date',
        'status',
        'winner_id',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'prize_value' => 'decimal:2',
            'ticket_price' => 'decimal:2',
            'draw_date' => 'datetime',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function winners(): HasMany
    {
        return $this->hasMany(Winner::class);
    }

    public function percentSold(): float
    {
        if ($this->total_tickets === 0) {
            return 0;
        }

        return round(($this->tickets_sold / $this->total_tickets) * 100, 1);
    }

    public function ticketsRemaining(): int
    {
        return max(0, $this->total_tickets - $this->tickets_sold);
    }

    public function oddsForQuantity(int $qty): array
    {
        $remaining = $this->ticketsRemaining();
        if ($remaining === 0) {
            return ['ratio' => '0', 'percent' => 0];
        }

        $totalAfterPurchase = $this->tickets_sold + $qty;
        $percent = round(($qty / ($totalAfterPurchase > $this->total_tickets ? $this->total_tickets : $this->total_tickets)) * 100, 2);
        $ratio = $qty > 0 ? round($this->total_tickets / $qty) : 0;

        return [
            'ratio' => $ratio,
            'percent' => $percent,
        ];
    }

    public function isHot(): bool
    {
        return $this->percentSold() > 75;
    }

    public function isEndingSoon(): bool
    {
        return $this->draw_date->diffInHours(now()) < 24 && $this->draw_date->isFuture();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'tech' => 'Tech',
            'travel' => 'Travel',
            'cash' => 'Cash',
            'experience' => 'Experience',
            default => ucfirst($this->category),
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match ($this->category) {
            'tech' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            'travel' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'cash' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'experience' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
            default => '',
        };
    }
}
