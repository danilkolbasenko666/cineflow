<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'file_path', 'media_type',
        'title', 'description', 'duration_seconds', 'order',
    ];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    /**
     * URL файла — определяет источник автоматически
     */
    public function getUrlAttribute(): string
    {
        if ($this->media_type === 'video_embed') {
            return $this->file_path; // внешняя ссылка YouTube/Vimeo
        }

        // 1. Файл загружен через форму → лежит в storage/app/public/
        if (Storage::disk('public')->exists($this->file_path)) {
            return Storage::url($this->file_path);
        }

        // 2. Сидовый/legacy файл → лежит в public/image/
        return asset('image/' . ltrim($this->file_path, '/'));
    }

    /**
     * Форматированная длительность для видео
     */
    public function getFormattedDurationAttribute(): string
    {
        if ($this->duration_seconds) {
            $m = floor($this->duration_seconds / 60);
            $s = $this->duration_seconds % 60;
            return sprintf('%02d:%02d', $m, $s);
        }
        return '00:24';
    }
}