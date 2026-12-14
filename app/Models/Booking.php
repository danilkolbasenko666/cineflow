<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number', 'client_id', 'author_id', 'service_id',
        'booking_date', 'booking_time', 'status',
        'brief', 'location', 'total_price',
        'prepayment', 'remaining', 'payment_method', 'terms_accepted',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'total_price' => 'decimal:2',
        'prepayment' => 'decimal:2',
        'remaining' => 'decimal:2',
        'terms_accepted' => 'boolean',
    ];

    public function client(): BelongsTo { return $this->belongsTo(User::class, 'client_id'); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'author_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function review(): HasOne { return $this->hasOne(Review::class); }

    // Статусы с цветами (для бейджей)
    public static function statusColors(): array
    {
        return [
            'pending'     => 'bg-warning text-dark',
            'confirmed'   => 'bg-primary text-white',
            'in_progress' => 'bg-info text-white',
            'completed'   => 'bg-success text-white',
            'cancelled'   => 'bg-danger text-white',
        ];
    }

    public function getStatusBadgeClass(): string
    {
        return self::statusColors()[$this->status] ?? 'bg-secondary';
    }

    public function getStatusLabel(): string
    {
        return [
            'pending'     => 'Ожидает',
            'confirmed'   => 'Подтверждён',
            'in_progress' => 'В работе',
            'completed'   => 'Готово',
            'cancelled'   => 'Отменён',
        ][$this->status] ?? $this->status;
    }
}