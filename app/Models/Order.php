<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'competition_id',
        'quantity',
        'total_price',
        'ticket_numbers',
        'stripe_payment_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'ticket_numbers' => 'array',
            'total_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    public static function generateTicketNumbers(int $quantity): array
    {
        $numbers = [];
        for ($i = 0; $i < $quantity; $i++) {
            $numbers[] = 'PD-' . str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        }
        return $numbers;
    }
}
