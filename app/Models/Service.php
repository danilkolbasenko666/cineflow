<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'description',
        'type', 'price', 'duration_hours', 'is_popular',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_popular' => 'boolean',
    ];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    public function getFormattedPriceAttribute(): string
    {
        return number_format((float)$this->price, 0, ',', ' ') . ' ₽';
    }
}