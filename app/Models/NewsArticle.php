<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'source',
        'url',
        'published_at',
        'category',
        'country_code',
        'content_preview',
        'positive_score',
        'negative_score',
        'sentiment',
        'matched_positive_words',
        'matched_negative_words',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'matched_positive_words' => 'array',
            'matched_negative_words' => 'array',
        ];
    }
}
