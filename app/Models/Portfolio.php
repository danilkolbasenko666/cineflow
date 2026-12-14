<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'file_path', 'media_type',
        'title', 'description', 'duration_seconds', 'order',
    ];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    public function getUrlAttribute(): string
{
    if ($this->media_type === 'video_embed') {
        return $this->file_path; 
    }
    return asset('image/' . $this->file_path); 
}
}